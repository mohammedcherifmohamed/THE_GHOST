<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesAndLocalizationTest extends TestCase
{
    public static function pageRoutesProvider(): array
    {
        return [
            'home' => ['/', 'Pflege kennt keine Grenzen'],
            'unternehmen' => ['/unternehmen', 'Ihr Erfolg ist unser Auftrag'],
            'bewerber' => ['/bewerber', 'Suchen Sie einen Arbeitsplatz in Deutschland?'],
            'aerzte' => ['/aerzte', 'Ärztevermittlung für Kliniken'],
            'academy' => ['/academy', 'Unsere Sprachschule: vor Ort und online'],
            'ueber-uns' => ['/ueber-uns', 'Über uns'],
            'kontakt' => ['/kontakt', 'Nachricht senden'],
            'kontakt-danke' => ['/kontakt/danke', 'Vielen Dank für Ihre Nachricht!'],
            'impressum' => ['/impressum', 'Angaben gemäß § 5 DDG'],
            'datenschutz' => ['/datenschutz', 'Datenschutzerklärung'],
        ];
    }

    #[DataProvider('pageRoutesProvider')]
    public function test_all_pages_render_successfully_in_german_by_default(string $uri, string $expectedGermanText): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSee('<html lang="de">', false);
        $response->assertSee($expectedGermanText);
        $response->assertSee('MI Recruiting');
    }

    public function test_locale_can_be_switched_to_french_and_persists_in_session(): void
    {
        $switchResponse = $this->from('/')->get('/lang/fr');

        $switchResponse->assertRedirect('/');
        $switchResponse->assertSessionHas('locale', 'fr');

        $homeResponse = $this->withSession(['locale' => 'fr'])->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee('<html lang="fr">', false);
        $homeResponse->assertSee('Les soins ne connaissent pas de frontières');
    }

    public function test_locale_can_be_switched_via_query_parameter(): void
    {
        $response = $this->get('/unternehmen?lang=fr');

        $response->assertOk();
        $response->assertSessionHas('locale', 'fr');
        $response->assertSee('<html lang="fr">', false);
        $response->assertSee('Votre succès est notre mission');
    }

    public function test_unsupported_locale_returns_not_found(): void
    {
        $response = $this->get('/lang/es');

        $response->assertNotFound();
        $response->assertSee('Seite nicht gefunden');
    }

    public function test_error_pages_render_with_branded_design(): void
    {
        $titles = [
            400 => 'Ungültige Anfrage',
            404 => 'Seite nicht gefunden',
            500 => 'Da ist etwas schiefgelaufen',
        ];

        foreach ($titles as $code => $title) {
            $html = view("errors.{$code}")->render();

            $this->assertStringContainsString('MI Recruiting', $html);
            $this->assertStringContainsString($title, $html);
            $this->assertStringContainsString('Was können Sie tun?', $html);
        }
    }

    public function test_datenschutz_page_is_only_available_in_german(): void
    {
        $response = $this->withSession(['locale' => 'fr'])->get('/datenschutz');

        $response->assertOk();
        $response->assertSee('<div lang="de"', false);
        $response->assertSee('Datenschutzerklärung');
        $response->assertSee('Les mentions légales et la politique de confidentialité sont disponibles uniquement en allemand.');
    }

    public function test_active_navigation_link_has_aria_current_page(): void
    {
        $response = $this->get('/academy');

        $response->assertOk();
        $response->assertSee('href="'.route('academy').'" aria-current="page"', false);
    }
}

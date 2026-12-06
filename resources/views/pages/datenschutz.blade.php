@extends('layouts.app')

@section('title', __('site.datenschutz.title'))
@section('meta_description', __('site.datenschutz.description'))

@section('content')
<section class="bg-navy text-white">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 py-12 sm:py-16">
    <h1 class="font-display text-3xl font-bold tracking-tight sm:text-5xl">{{ __('site.datenschutz.heading') }}</h1>
  </div>
</section>

<section class="py-12 sm:py-16">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="max-w-3xl">
      @if (filled(__('site.legal.notice')))
        <p class="mb-6 rounded-lg bg-mist px-4 py-3 text-base">{{ __('site.legal.notice') }}</p>
      @endif
      <div lang="de" class="legal !mt-0 [&>h2:first-child]:mt-0">
        <h2>Allgemeine Informationen</h2>
        <p>Im Folgenden erhalten Sie einen verständlichen Überblick darüber, was mit Ihren personenbezogenen Daten geschieht, wenn Sie unsere Website besuchen. Personenbezogene Daten sind alle Informationen, mit denen Sie persönlich identifiziert werden können. Ausführliche Details zum Thema Datenschutz finden Sie in unserer Datenschutzerklärung weiter unten auf dieser Seite.</p>

        <h2>Datenerfassung auf dieser Website</h2>
        <h3>Wer ist für die Datenerfassung zuständig?</h3>
        <p>Die Verantwortung für die Datenverarbeitung auf dieser Website liegt beim Betreiber der Website. Die entsprechenden Kontaktdaten finden Sie im Abschnitt „Verantwortliche Stelle“ weiter unten in dieser Datenschutzerklärung.</p>
        <h3>Wie werden Ihre Daten erfasst?</h3>
        <p>Es gibt zwei Wege, wie wir Daten von Ihnen erhalten:</p>
        <p><strong>Daten, die Sie selbst eingeben:</strong> Zum Beispiel, wenn Sie ein Formular ausfüllen und uns Informationen mitteilen.</p>
        <p><strong>Daten, die automatisch erfasst werden:</strong> Beim Besuch der Website erheben unsere IT-Systeme automatisch bestimmte technische Informationen, wie etwa den verwendeten Browser, das Betriebssystem oder den Zeitpunkt des Zugriffs. Diese Erfassung erfolgt entweder automatisch oder auf Grundlage Ihrer Einwilligung.</p>
        <h3>Warum erfassen wir Ihre Daten?</h3>
        <p>Ein Teil der erhobenen Daten ist notwendig, um den einwandfreien Betrieb der Website sicherzustellen. Andere Informationen helfen uns dabei, das Verhalten der Nutzer zu analysieren und unsere Website entsprechend zu optimieren.</p>
        <h3>Welche Rechte haben Sie bezüglich Ihrer Daten?</h3>
        <p>Sie haben jederzeit das Recht, kostenlos Auskunft über Herkunft, Empfänger und Zweck Ihrer gespeicherten personenbezogenen Daten zu erhalten. Außerdem haben Sie das Recht:</p>
        <ul>
          <li>die Berichtigung unrichtiger Daten zu verlangen,</li>
          <li>die Löschung Ihrer Daten zu fordern,</li>
          <li>die Einschränkung der Verarbeitung zu verlangen,</li>
          <li>unter bestimmten Voraussetzungen der Verarbeitung zu widersprechen,</li>
          <li>und das Recht auf Datenübertragbarkeit, d. h. Sie können verlangen, dass wir Ihnen oder einem Dritten die Daten in einem gängigen, maschinenlesbaren Format zur Verfügung stellen.</li>
        </ul>
        <p>Wenn Sie eine Einwilligung zur Datenverarbeitung erteilt haben, können Sie diese jederzeit mit Wirkung für die Zukunft widerrufen.</p>
        <p>Außerdem steht Ihnen ein Beschwerderecht bei der zuständigen Aufsichtsbehörde zu, wenn Sie der Meinung sind, dass Ihre Daten unrechtmäßig verarbeitet werden.</p>

        <h2>Hosting</h2>
        <p>Unsere Website wird bei einem externen Dienstleister gehostet (Webhosting-Anbieter). Die personenbezogenen Daten, die auf dieser Website erfasst werden, werden daher auf den Servern des Hosters gespeichert. Dazu können insbesondere gehören:</p>
        <ul>
          <li>IP-Adressen</li>
          <li>Meta- und Kommunikationsdaten</li>
          <li>Websitezugriffe</li>
          <li>Kontaktdaten</li>
          <li>Vertragsdaten</li>
          <li>sonstige Daten, die über die Website generiert werden</li>
        </ul>
        <p>Der Einsatz des Hosters erfolgt zum Zweck der sicheren, schnellen und zuverlässigen Bereitstellung unserer Website durch einen professionellen Anbieter (berechtigtes Interesse gemäß Art. 6 Abs. 1 lit. f DSGVO).</p>
        <p>Wenn eine entsprechende Einwilligung abgefragt wurde (z. B. zur Speicherung von Cookies oder Zugriff auf Informationen im Endgerät), erfolgt die Verarbeitung ausschließlich auf Grundlage von Art. 6 Abs. 1 lit. a DSGVO. Die Einwilligung ist jederzeit widerrufbar.</p>
        <h3>Einsatz von Auftragsverarbeitung</h3>
        <p>Wir haben mit dem Hoster einen Vertrag zur Auftragsverarbeitung (AVV) geschlossen. Dieser stellt sicher, dass die Daten nur entsprechend unseren Anweisungen und im Rahmen der geltenden Datenschutzgesetze verarbeitet werden.</p>

        <h2>Allgemeine Hinweise und Pflichtinformationen</h2>
        <h3>Datenschutz</h3>
        <p>Der Schutz Ihrer persönlichen Daten ist uns ein wichtiges Anliegen. Wir behandeln Ihre personenbezogenen Daten vertraulich und entsprechend der gesetzlichen Datenschutzvorschriften sowie dieser Datenschutzerklärung.</p>
        <p>Wenn Sie diese Website nutzen, werden verschiedene personenbezogene Daten erhoben. Personenbezogene Daten sind Daten, mit denen Sie persönlich identifiziert werden können. In dieser Datenschutzerklärung erklären wir, welche Daten wir erheben, wie wir sie nutzen und zu welchem Zweck.</p>
        <p>Wir weisen darauf hin, dass die Datenübertragung im Internet (z. B. bei der Kommunikation per E-Mail) Sicherheitslücken aufweisen kann. Ein lückenloser Schutz der Daten vor dem Zugriff durch Dritte ist nicht möglich.</p>
        <h3>Hinweis zur verantwortlichen Stelle</h3>
        <p>Die verantwortliche Stelle für die Datenverarbeitung auf dieser Website ist:</p>
        <p><strong>Mohammed SELMET</strong><br>Adresse: Arthur Gruber Str 74, 71065 Sindelfingen<br>Telefon: <a href="tel:+4915511311390">+49 15511311390</a><br>E-Mail: <a href="mailto:kontakt@mi-recruiting.com">kontakt@mi-recruiting.com</a></p>
        <p>Verantwortliche Stelle ist die natürliche oder juristische Person, die allein oder gemeinsam mit anderen über die Zwecke und Mittel der Verarbeitung von personenbezogenen Daten entscheidet.</p>
        <h3>Speicherdauer</h3>
        <p>Soweit innerhalb dieser Datenschutzerklärung keine speziellere Speicherdauer genannt wurde, verbleiben Ihre personenbezogenen Daten bei uns, bis der Zweck für die Datenverarbeitung entfällt. Wenn Sie ein berechtigtes Löschersuchen geltend machen oder eine Einwilligung zur Datenverarbeitung widerrufen, werden Ihre Daten gelöscht, sofern wir keine anderen rechtlich zulässigen Gründe für die Speicherung haben (z. B. steuer- oder handelsrechtliche Aufbewahrungsfristen); in letzterem Fall erfolgt die Löschung nach Wegfall dieser Gründe.</p>
        <h3>Allgemeine Hinweise zu den Rechtsgrundlagen der Datenverarbeitung auf dieser Website</h3>
        <p>Die Verarbeitung Ihrer personenbezogenen Daten erfolgt auf Grundlage der Datenschutz-Grundverordnung (DSGVO). Je nachdem, zu welchem Zweck die Daten erhoben werden, stützen wir uns dabei auf unterschiedliche Rechtsgrundlagen:</p>
        <p><strong>Art. 6 Abs. 1 lit. a DSGVO (Einwilligung):</strong> Wenn Sie uns ausdrücklich Ihre Zustimmung gegeben haben, z. B. zur Nutzung von Cookies oder zur Kontaktaufnahme über ein Formular.</p>
        <p><strong>Art. 6 Abs. 1 lit. b DSGVO (Vertragserfüllung):</strong> Wenn die Verarbeitung Ihrer Daten zur Erfüllung eines Vertrags oder zur Durchführung vorvertraglicher Maßnahmen erforderlich ist, etwa bei Anfragen zu unseren Leistungen.</p>
        <p><strong>Art. 6 Abs. 1 lit. c DSGVO (rechtliche Verpflichtung):</strong> Wenn wir gesetzlich verpflichtet sind, bestimmte Daten zu verarbeiten, z. B. zur Erfüllung steuerrechtlicher Vorgaben.</p>
        <p><strong>Art. 6 Abs. 1 lit. f DSGVO (berechtigtes Interesse):</strong> Wenn wir ein berechtigtes Interesse an der Verarbeitung Ihrer Daten haben, z. B. zur technisch fehlerfreien und sicheren Bereitstellung der Website oder zur Reichweitenanalyse – vorausgesetzt, Ihre Interessen überwiegen nicht.</p>
        <p>Sofern eine Einwilligung eingeholt wurde, erfolgt die Datenverarbeitung ausschließlich auf dieser Grundlage (Art. 6 Abs. 1 lit. a DSGVO). Die Einwilligung kann jederzeit mit Wirkung für die Zukunft widerrufen werden.</p>
        <h3>Wer erhält Ihre personenbezogenen Daten?</h3>
        <p>Damit wir unsere Leistungen erbringen und die Website betreiben können, ist es manchmal nötig, Ihre Daten an andere Stellen weiterzugeben. Das geschieht nur dann, wenn es erlaubt ist oder Sie vorher zugestimmt haben.</p>
        <p>Mögliche Empfänger sind zum Beispiel:</p>
        <ul>
          <li>Technische Dienstleister, die uns beim Betrieb dieser Website unterstützen (z. B. Webhosting oder Wartung)</li>
          <li>Behörden oder Ämter, falls wir gesetzlich dazu verpflichtet sind</li>
          <li>Kooperationspartner, sofern Sie Ihre ausdrückliche Einwilligung erteilt haben</li>
        </ul>
        <p>Alle diese Empfänger sind verpflichtet, mit Ihren Daten sorgfältig und sicher umzugehen und sie nur für den jeweiligen Zweck zu verwenden.</p>
        <p>Falls wir Daten in Länder außerhalb der EU oder des Europäischen Wirtschaftsraums (EWR) übermitteln, achten wir darauf, dass ein angemessenes Datenschutzniveau gewährleistet ist – zum Beispiel durch sogenannte EU-Standardvertragsklauseln.</p>
        <h3>Widerruf Ihrer Einwilligung zur Datenverarbeitung</h3>
        <p>Sofern Sie uns eine Einwilligung zur Verarbeitung Ihrer personenbezogenen Daten erteilt haben, können Sie diese jederzeit und ohne Angabe von Gründen widerrufen.</p>
        <p>Der Widerruf wirkt sich nur auf die Zukunft aus und berührt nicht die Rechtmäßigkeit der Datenverarbeitung, die bis zum Widerruf auf Basis Ihrer Einwilligung erfolgt ist.</p>
        <p>Um Ihre Einwilligung zu widerrufen, genügt eine einfache Mitteilung an uns – zum Beispiel per E-Mail.</p>
        <p>Nach Ihrem Widerruf werden wir die Verarbeitung Ihrer Daten, für die die Einwilligung erforderlich war, einstellen, sofern keine andere Rechtsgrundlage besteht.</p>
        <h3>Beschwerderecht bei der zuständigen Aufsichtsbehörde</h3>
        <p>Sie haben das Recht, sich bei einer Datenschutz-Aufsichtsbehörde zu beschweren, wenn Sie der Meinung sind, dass die Verarbeitung Ihrer personenbezogenen Daten gegen geltendes Datenschutzrecht verstößt.</p>
        <p>Die zuständige Aufsichtsbehörde richtet sich in der Regel nach Ihrem Wohn- oder Aufenthaltsort, Ihrem Arbeitsplatz oder dem Ort des mutmaßlichen Verstoßes.</p>
        <p>Eine Beschwerde bei einer Aufsichtsbehörde schließt andere Rechtsbehelfe, insbesondere den Rechtsweg, nicht aus.</p>
        <h3>Recht auf Datenübertragbarkeit</h3>
        <p>Sie haben das Recht, die personenbezogenen Daten, die Sie uns bereitgestellt haben, in einem strukturierten, gängigen und maschinenlesbaren Format zu erhalten. Außerdem können Sie verlangen, dass wir diese Daten direkt an einen anderen Verantwortlichen übertragen, soweit dies technisch machbar ist.</p>
        <p>Dieses Recht gilt nur für Daten, die auf Ihrer Einwilligung oder einem Vertrag basieren und deren Verarbeitung automatisiert erfolgt.</p>
        <h3>Auskunft, Berichtigung und Löschung</h3>
        <p>Sie haben das Recht, jederzeit kostenlos Auskunft darüber zu erhalten, welche personenbezogenen Daten wir über Sie speichern. Außerdem können Sie die Berichtigung unrichtiger oder unvollständiger Daten verlangen.</p>
        <p>Wenn Sie möchten, können Sie auch die Löschung Ihrer personenbezogenen Daten verlangen, soweit dem keine gesetzlichen Aufbewahrungspflichten oder berechtigten Interessen entgegenstehen.</p>
        <h3>Recht auf Einschränkung der Verarbeitung</h3>
        <p>Sie haben das Recht, die Verarbeitung Ihrer personenbezogenen Daten unter bestimmten Voraussetzungen einzuschränken. Das bedeutet, dass Ihre Daten zwar gespeichert, aber nicht weiterverarbeitet werden dürfen.</p>
        <p>Dieses Recht besteht insbesondere, wenn</p>
        <ul>
          <li>Sie die Richtigkeit der Daten bestreiten,</li>
          <li>die Verarbeitung unrechtmäßig ist, Sie aber statt der Löschung die Einschränkung verlangen,</li>
          <li>wir die Daten für die Zwecke der Verarbeitung nicht mehr benötigen, Sie diese jedoch zur Geltendmachung, Ausübung oder Verteidigung von Rechtsansprüchen benötigen,</li>
          <li>Sie Widerspruch gegen die Verarbeitung eingelegt haben und noch nicht feststeht, ob unsere berechtigten Gründe gegenüber Ihren Gründen überwiegen.</li>
        </ul>
        <h3>Ablehnung unerwünschter E-Mails</h3>
        <p>Wir widersprechen hiermit der Nutzung der im Zusammenhang mit den im Impressum zu machenden Pflichtangaben veröffentlichten Kontaktdaten zur Übersendung von nicht ausdrücklich von uns angeforderten Werbe- und Informationsmaterialien.</p>
        <p>Die Betreiber dieser Website und ihrer Seiten behalten sich ausdrücklich rechtliche Schritte im Falle der unverlangten Zusendung von Werbeinformationen, etwa über SPAM-Nachrichten, vor.</p>

        <h2>Datenerfassung auf unserer Website</h2>
        <h3>Cookies</h3>
        <p>Auf unseren Internetseiten verwenden wir teilweise sogenannte Cookies. Diese kleinen Textdateien richten auf Ihrem Computer keinen Schaden an und enthalten keine Viren. Cookies helfen uns, unser Angebot für Sie nutzerfreundlicher, effizienter und sicherer zu gestalten. Ihr Browser speichert diese Dateien auf Ihrem Gerät.</p>
        <p>Die meisten Cookies, die wir verwenden, sind sogenannte Session-Cookies. Sie werden automatisch gelöscht, sobald Sie Ihren Besuch beenden. Andere Cookies bleiben auf Ihrem Gerät gespeichert, bis Sie sie selbst löschen. Diese helfen uns, Ihren Browser bei Ihrem nächsten Besuch wiederzuerkennen.</p>
        <p>Sie können Ihren Browser so einstellen, dass Sie über das Setzen von Cookies informiert werden und diese nur im Einzelfall erlauben. Außerdem können Sie die Annahme von Cookies für bestimmte Fälle oder generell deaktivieren sowie die Cookies automatisch beim Schließen des Browsers löschen lassen. Bitte beachten Sie, dass bei Deaktivierung von Cookies manche Funktionen dieser Website eingeschränkt sein können.</p>
        <p>Cookies, die für den reibungslosen Ablauf der elektronischen Kommunikation oder zur Bereitstellung von von Ihnen gewünschten Funktionen (z. B. Warenkorbfunktion) notwendig sind, werden auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO gespeichert. Wir haben ein berechtigtes Interesse daran, diese Cookies zu verwenden, um unsere Dienste technisch fehlerfrei und optimiert anzubieten.</p>
        <p>Andere Cookies, etwa zur Analyse Ihres Surfverhaltens, werden in dieser Datenschutzerklärung gesondert behandelt.</p>
        <h3>Server-Log-Dateien</h3>
        <p>Bei jedem Besuch unserer Website werden automatisch Daten in sogenannten Server-Log-Dateien gespeichert. Diese Daten umfassen beispielsweise:</p>
        <ul>
          <li>Ihre IP-Adresse</li>
          <li>Datum und Uhrzeit des Zugriffs</li>
          <li>Name und URL der aufgerufenen Datei</li>
          <li>Website, von der Sie uns besuchen (Referrer)</li>
          <li>verwendeter Browser und Betriebssystem</li>
          <li>Übertragene Datenmenge</li>
          <li>Meldung, ob der Zugriff erfolgreich war</li>
        </ul>
        <p>Diese Daten werden ausschließlich zum Zweck der Sicherstellung eines störungsfreien Betriebs der Website, zur Verbesserung unseres Angebots und zur Sicherheit der IT-Systeme verarbeitet.</p>
        <p>Eine Zuordnung der Daten zu einer bestimmten Person erfolgt nicht. Die Daten werden spätestens nach 7 Tagen gelöscht, sofern keine gesetzliche Aufbewahrungspflicht besteht.</p>
      </div>
    </div>
  </div>
</section>
@endsection

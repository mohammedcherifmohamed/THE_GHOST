@extends('layouts.app')

@section('title', __('site.impressum.title'))
@section('meta_description', __('site.impressum.description'))

@section('content')
<section class="bg-navy text-white">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 py-12 sm:py-16">
    <h1 class="font-display text-3xl font-bold tracking-tight sm:text-5xl">{{ __('site.impressum.heading') }}</h1>
  </div>
</section>

<section class="py-12 sm:py-16">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="max-w-3xl">
      @if (filled(__('site.legal.notice')))
        <p class="mb-6 rounded-lg bg-mist px-4 py-3 text-base">{{ __('site.legal.notice') }}</p>
      @endif
      <div lang="de" class="legal !mt-0 [&>h2:first-child]:mt-0">
        <h2>Angaben gemäß § 5 DDG</h2>
        <p><strong>MI Recruiting</strong></p>
        <p>Rechtsform: Einzelunternehmen<br>Inhaber: Mohammed Selmet<br>Adresse: Arthur Gruber Str 74, 71065 Sindelfingen, Deutschland<br><strong>Wirtschafts-Identifikationsnummer nach § 139c AO:</strong> DE466421080</p>
        <h2>Kontakt</h2>
        <p>Telefon: +49 15511311390<br>WhatsApp: +49 15510469603<br>E-Mail: <a href="mailto:kontakt@mi-recruiting.com">kontakt@mi-recruiting.com</a><br>Website: www.mi-recruiting.com</p>
        <h2>EU-Streitschlichtung</h2>
        <p>Die Europäische Kommission stellt eine Plattform zur <strong>Online-Streitbeilegung (OS)</strong> bereit: <a href="https://ec.europa.eu/consumers/odr" rel="noopener">https://ec.europa.eu/consumers/odr</a><br>Unsere E-Mail-Adresse finden Sie oben im Impressum.</p>
        <h2>Verbraucherstreitbeilegung / Universalschlichtungsstelle</h2>
        <p>Wir sind <strong>nicht verpflichtet</strong> und <strong>nicht bereit</strong>, an einem Streitbeilegungsverfahren vor einer <strong>Verbraucherschlichtungsstelle</strong> teilzunehmen.</p>
      </div>
    </div>
  </div>
</section>
@endsection

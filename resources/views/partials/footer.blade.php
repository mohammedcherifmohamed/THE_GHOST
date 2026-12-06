@php
  $footerPages = [
      'unternehmen' => __('site.layout.footer.pages.unternehmen'),
      'bewerber' => __('site.layout.footer.pages.bewerber'),
      'aerzte' => __('site.layout.footer.pages.aerzte'),
      'academy' => __('site.layout.footer.pages.academy'),
      'ueber-uns' => __('site.layout.footer.pages.ueber-uns'),
      'kontakt' => __('site.layout.footer.pages.kontakt'),
  ];
@endphp

<footer class="bg-navy text-white/85">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 grid gap-10 py-14 md:grid-cols-12">
    <div class="md:col-span-5">
      <p class="font-display text-2xl font-bold text-white">MI Recruiting</p>
      <p class="mt-3 max-w-sm leading-relaxed">{{ __('site.layout.footer.tagline') }}</p>
    </div>

    <div class="md:col-span-3">
      <p class="font-semibold text-white">{{ __('site.layout.footer.pages_heading') }}</p>
      <ul class="mt-3 space-y-2">
        @foreach ($footerPages as $routeName => $label)
          <li><a class="hover:text-sunflower" href="{{ route($routeName) }}">{{ $label }}</a></li>
        @endforeach
      </ul>
    </div>

    <div class="md:col-span-4">
      <p class="font-semibold text-white">{{ __('site.layout.footer.contact_heading') }}</p>
      <ul class="mt-3 space-y-2">
        <li><a class="hover:text-sunflower" href="mailto:kontakt@mi-recruiting.com">E-mail: kontakt@mi-recruiting.com</a></li>
        <li><a class="hover:text-sunflower" href="tel:+4915511311390">TEL: +49 15511311390</a></li>
        <li><a class="hover:text-sunflower" href="https://wa.me/4915510469603">WhatsApp: +49 15510469603</a></li>
        <li>{{ __('site.kontakt.labels.address') }}: Arthur-Gruber Str 74 <br> 71065 Sindelfingen</li>
      </ul>
    </div>
  </div>

  <div class="border-t border-white/10">
    <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 flex flex-wrap items-center justify-between gap-4 py-6">
      <p class="text-sm font-semibold uppercase tracking-[0.22em] text-white/55">{{ __('site.layout.footer.follow_us') }}</p>
      <x-social-links variant="footer" />
    </div>
    <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center gap-x-6 gap-y-2 px-5 pb-6 text-sm text-white/70 sm:px-8">
      <a class="hover:text-sunflower" href="{{ route('impressum') }}">{{ __('site.layout.footer.legal.impressum') }}</a>
      @if (Route::has('datenschutz'))
        <a class="hover:text-sunflower" href="{{ route('datenschutz') }}">{{ __('site.layout.footer.legal.datenschutz') }}</a>
      @endif
    </div>
  </div>
</footer>

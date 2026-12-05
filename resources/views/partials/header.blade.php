@php
  $navItems = [
      'ueber-uns' => __('site.layout.nav.ueber-uns'),
      'unternehmen' => __('site.layout.nav.unternehmen'),
      'bewerber' => __('site.layout.nav.bewerber'),
      'aerzte' => __('site.layout.nav.aerzte'),
      'academy' => __('site.layout.nav.academy'),
  ];
@endphp

<header class="sticky top-0 z-40 border-b border-line bg-paper/95 backdrop-blur">
  <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
    <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5 rounded focus-visible:outline-2 focus-visible:outline-navy" aria-label="MI Recruiting">
      <img src="{{ asset('images/logo2.jpeg') }}" alt="MI Recruiting" class="h-10 w-auto shrink-0 object-contain sm:h-12">
      <div class="flex min-w-0 flex-col">
        <span class="font-display text-base font-bold tracking-[0.14em] text-navy sm:text-xl">MI Recruiting</span>
        <p class="text-[10px] leading-snug text-muted sm:text-[11px] lg:hidden xl:block">{{ __('site.layout.tagline') }}</p>
      </div>
    </a>

    <nav class="hidden items-center gap-6 lg:flex xl:gap-8" aria-label="{{ __('site.layout.main_nav_label') }}">
      @foreach ($navItems as $routeName => $label)
        <a href="{{ route($routeName) }}"@if (request()->routeIs($routeName)) aria-current="page"@endif class="navlink whitespace-nowrap rounded px-1 py-2 font-medium text-ink hover:text-orange focus-visible:outline-2 focus-visible:outline-navy">
          {{ $label }}
        </a>
      @endforeach
    </nav>

    <div class="flex shrink-0 items-center gap-3">
      <div class="flex overflow-hidden rounded-full border border-line text-sm font-semibold" role="group" aria-label="{{ __('site.layout.lang_group_label') }}">
        <a href="{{ route('lang.switch', 'fr') }}"
           class="langbtn flex items-center justify-center px-2.5 py-1.5"
           aria-pressed="{{ app()->isLocale('fr') ? 'true' : 'false' }}"
           aria-label="Français">
          <img src="{{ asset('images/frensh-flah.png') }}" alt="Français" class="h-4 w-6 rounded-[2px] object-cover">
        </a>
        <a href="{{ route('lang.switch', 'de') }}"
           class="langbtn flex items-center justify-center px-2.5 py-1.5"
           aria-pressed="{{ app()->isLocale('de') ? 'true' : 'false' }}"
           aria-label="Deutsch">
          <img src="{{ asset('images/germany-flag.png') }}" alt="Deutsch" class="h-4 w-6 rounded-[2px] object-cover">
        </a>
      </div>

      <a href="{{ route('kontakt') }}"@if (request()->routeIs('kontakt')) aria-current="page"@endif
         class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-navy text-white hover:bg-navy-deep focus-visible:outline-navy max-lg:hidden !py-2">
        {{ __('site.layout.nav.kontakt') }}
      </a>

      <button type="button" id="menu-btn" class="grid size-10 place-items-center rounded-lg border border-line lg:hidden" aria-expanded="false" aria-controls="menu" aria-label="{{ __('site.layout.menu_label') }}">
        <svg viewBox="0 0 24 24" class="size-6 text-navy" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>

  <nav id="menu" class="hidden border-t border-line bg-paper lg:hidden" aria-label="{{ __('site.layout.mobile_nav_label') }}">
    <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 flex flex-col py-3 text-lg">
      @foreach ($navItems as $routeName => $label)
        <a href="{{ route($routeName) }}"@if (request()->routeIs($routeName)) aria-current="page"@endif
           class="border-b border-line/70 py-3 font-medium text-ink">
          {{ $label }}
        </a>
      @endforeach
      <a href="{{ route('kontakt') }}"@if (request()->routeIs('kontakt')) aria-current="page"@endif
         class="py-3 font-semibold text-navy">
        {{ __('site.layout.nav.kontakt') }}
      </a>
    </div>
  </nav>
</header>

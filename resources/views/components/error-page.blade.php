@props([
    'code',
    'eyebrow',
    'title',
    'text',
])

<section class="overflow-hidden bg-navy text-white">
  <div class="mx-auto grid w-full max-w-6xl items-center gap-8 px-5 pb-14 pt-12 sm:px-8 sm:pb-20 sm:pt-16 md:grid-cols-12">
    <div class="rise md:col-span-8">
      <p class="font-display text-xs font-semibold uppercase tracking-[0.24em] text-sunflower">{{ $eyebrow }}</p>
      <h1 class="mt-3 font-display text-4xl font-bold leading-[1.08] tracking-tight text-balance sm:text-5xl">{{ $title }}</h1>
      <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/85 sm:text-xl">{{ $text }}</p>
    </div>
    <div class="md:col-span-4 md:justify-self-end" aria-hidden="true">
      <p class="font-display text-8xl font-bold leading-none tracking-tight text-white/10 sm:text-9xl">{{ $code }}</p>
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
      <div class="lg:col-span-7">
        <div class="rounded-2xl border border-line bg-paper p-8 sm:p-10">
          <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-navy sm:text-3xl">{{ __('site.errors.help_title') }}</h2>
          <p class="mt-4 text-lg leading-relaxed text-muted">{{ __('site.errors.help_text') }}</p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a class="inline-flex items-center justify-center rounded-full bg-navy px-7 py-3.5 font-semibold text-white transition-colors hover:bg-navy-deep focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy" href="{{ route('home') }}">{{ __('site.errors.cta_home') }}</a>
            <a class="inline-flex items-center justify-center rounded-full border-2 border-navy px-7 py-3.5 font-semibold text-navy transition-colors hover:bg-navy hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy" href="{{ route('kontakt') }}">{{ __('site.errors.cta_contact') }}</a>
          </div>
        </div>
      </div>

      <div class="lg:col-span-5">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-muted">{{ __('site.errors.contact_heading') }}</p>
        <dl class="mt-4">
          <div class="border-t border-line py-4">
            <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.email') }}</dt>
            <dd class="mt-1 text-lg font-medium text-ink"><a class="text-raspberry underline" href="mailto:kontakt@mi-recruiting.com">kontakt@mi-recruiting.com</a></dd>
          </div>
          <div class="border-t border-line py-4">
            <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.phone') }}</dt>
            <dd class="mt-1 text-lg font-medium text-ink"><a class="text-raspberry underline" href="tel:+4915511311390">+49 15511311390</a><br><a class="text-raspberry underline" href="https://wa.me/4915510469603">+49 15510469603 (WhatsApp)</a></dd>
          </div>
          <div class="border-t border-line py-4">
            <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.hours') }}</dt>
            <dd class="mt-1 text-lg font-medium text-ink">{{ __('site.kontakt.labels.hours_value') }}</dd>
          </div>
        </dl>
      </div>
    </div>
  </div>
</section>

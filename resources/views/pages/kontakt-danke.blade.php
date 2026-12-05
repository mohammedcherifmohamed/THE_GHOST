@extends('layouts.app')

@section('title', __('site.kontakt_danke.title'))
@section('meta_description', __('site.kontakt_danke.description'))

@section('content')
<section class="overflow-hidden bg-navy text-white">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 pb-14 pt-12 sm:pb-20 sm:pt-16">
    <div class="rise max-w-3xl">
      <p class="font-display text-xs font-semibold uppercase tracking-[0.24em] text-sunflower">{{ __('site.kontakt_danke.hero.eyebrow') }}</p>
      <h1 class="mt-3 font-display text-4xl font-bold leading-[1.08] tracking-tight text-balance sm:text-5xl">{{ __('site.kontakt_danke.hero.title') }}</h1>
      <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/85 sm:text-xl">{{ __('site.kontakt_danke.hero.subtitle') }}</p>
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
      <div class="lg:col-span-7">
        <div class="rounded-2xl border border-line bg-paper p-8 sm:p-10">
          <div class="inline-flex size-12 items-center justify-center rounded-full bg-sunflower/20">
            <x-check-icon color="text-navy" class="!mt-0 size-6" />
          </div>
          <h2 class="mt-6 font-display text-2xl font-bold leading-tight tracking-tight text-navy sm:text-3xl">{{ __('site.kontakt_danke.card.title') }}</h2>
          <p class="mt-4 text-lg leading-relaxed text-muted">{{ __('site.kontakt_danke.card.text') }}</p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a class="inline-flex items-center justify-center rounded-full bg-navy px-7 py-3.5 font-semibold text-white transition-colors hover:bg-navy-deep focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy" href="{{ route('home') }}">{{ __('site.kontakt_danke.card.cta_home') }}</a>
            <a class="inline-flex items-center justify-center rounded-full border-2 border-navy px-7 py-3.5 font-semibold text-navy transition-colors hover:bg-navy hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy" href="{{ route('kontakt') }}">{{ __('site.kontakt_danke.card.cta_contact') }}</a>
          </div>
        </div>
      </div>

      <dl class="lg:col-span-5">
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
</section>
@endsection

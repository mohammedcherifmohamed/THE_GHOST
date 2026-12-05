@extends('layouts.app')

@section('title', __('site.aerzte.title'))
@section('meta_description', __('site.aerzte.description'))

@section('content')
<section class="relative isolate overflow-hidden bg-navy text-white">
  <img src="{{ asset('images/doctors.png') }}" alt="{{ __('site.aerzte.hero.image_alt') }}" class="absolute inset-0 h-full w-full object-cover object-top" decoding="async">
  <div class="absolute inset-0 bg-gradient-to-br from-navy-deep/95 via-navy/85 to-navy/60" aria-hidden="true"></div>
  <div class="relative mx-auto w-full max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
    <div class="rise max-w-2xl">
      <h1 class="font-display text-4xl font-bold leading-[1.08] tracking-tight text-balance sm:text-5xl">{{ __('site.aerzte.hero.title') }}</h1>
      <p class="mt-6 text-lg leading-relaxed text-white/85 sm:text-xl">{{ __('site.aerzte.hero.subtitle') }}</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-sunflower text-navy hover:bg-white focus-visible:outline-sunflower" href="{{ route('kontakt') }}">{{ __('site.aerzte.hero.cta') }}</a>
      </div>
    </div>
  </div>
</section>

<section class="pt-16 sm:pt-20 pb-4">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-8 lg:grid-cols-12">
      <div class="lg:col-span-7 space-y-5">
        <p class="text-lg leading-relaxed text-ink">{{ __('site.aerzte.intro.p1') }}</p>
        <p class="text-lg leading-relaxed text-ink"><strong>{{ __('site.aerzte.intro.p2_strong') }}</strong> {{ __('site.aerzte.intro.p2_rest') }}</p>
      </div>
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-8 lg:grid-cols-2">
      <div class="rounded-2xl bg-mist p-7 sm:p-10">
        <h2 class="font-display text-xl font-semibold leading-snug text-navy !text-2xl">{{ __('site.aerzte.clinics.title') }}</h2>
        <p class="mt-3 leading-relaxed">{{ __('site.aerzte.clinics.intro') }}</p>
        <p class="mt-6 font-display text-lg font-semibold text-navy">{{ __('site.aerzte.clinics.advantages_title') }}</p>
        <ul class="mt-4 space-y-5">
          @foreach (__('site.aerzte.clinics.items') as $item)
            <li class="flex gap-3">
              <x-check-icon />
              <div>
                <p class="font-semibold text-ink">{{ $item['title'] }}</p>
                <p class="mt-1 leading-relaxed text-ink">{{ $item['text'] }}</p>
              </div>
            </li>
          @endforeach
        </ul>
      </div>

      <div class="rounded-2xl bg-navy p-7 text-white sm:p-10 [&_p]:text-white [&_.font-semibold]:text-white">
        <h2 class="font-display text-2xl font-semibold">{{ __('site.aerzte.doctors.title') }}</h2>
        <p class="mt-3 leading-relaxed text-white/90">{{ __('site.aerzte.doctors.intro') }}</p>
        <p class="mt-6 font-display text-lg font-semibold">{{ __('site.aerzte.doctors.offer_title') }}</p>
        <ul class="mt-4 space-y-5 text-white">
          @foreach (__('site.aerzte.doctors.items') as $item)
            <li class="flex gap-3">
              <x-check-icon color="text-sunflower" />
              <div>
                <p class="font-semibold text-ink">{{ $item['title'] }}</p>
                <p class="mt-1 leading-relaxed text-ink">{{ $item['text'] }}</p>
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="bg-mist py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-10 lg:grid-cols-12">
      <div class="lg:col-span-5">
        <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance">{{ __('site.aerzte.process.title') }}</h2>
        <p class="text-lg leading-relaxed text-ink mt-5 font-display text-xl font-semibold text-raspberry">{{ __('site.aerzte.process.tagline') }}</p>
      </div>
      <ol class="relative lg:col-span-7 before:absolute before:left-5 before:top-3 before:h-[calc(100%-2rem)] before:w-0.5 before:bg-line before:content-['']">
        @foreach (__('site.aerzte.process.steps') as $step)
          <li class="relative flex gap-5 pb-8 last:pb-0">
            <span class="relative z-10 grid size-10 shrink-0 place-items-center rounded-full bg-raspberry font-display text-lg font-bold text-white" aria-hidden="true">{{ $loop->iteration }}</span>
            <div>
              <h3 class="font-display text-xl font-semibold leading-snug text-navy">{{ $step['title'] }}</h3>
              <p class="mt-1 text-lg leading-relaxed">{{ $step['text'] }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </div>
</section>

<x-cta-banner
  :title="__('site.aerzte.cta.title')"
  :text="__('site.aerzte.cta.text')"
  :primaryLabel="__('site.aerzte.cta.primary_label')"
/>
@endsection

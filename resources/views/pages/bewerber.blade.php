@extends('layouts.app')

@section('title', __('site.bewerber.title'))
@section('meta_description', __('site.bewerber.description'))

@push('styles')
<style>
@keyframes hero-slide{0%{opacity:0}6%{opacity:1}30%{opacity:1}36%{opacity:0}100%{opacity:0}}
.hero-slide{position:absolute;top:0;left:0;height:100%;width:100%;object-fit:cover;object-position:center;opacity:0;animation:hero-slide 18s linear infinite}
.hero-slide:first-child{opacity:1}
.hero-slide:nth-child(2){animation-delay:6s}
.hero-slide:nth-child(3){animation-delay:12s}
@media (prefers-reduced-motion:reduce){.hero-slide{animation:none}}
</style>
@endpush

@section('content')
<section class="relative isolate overflow-hidden bg-navy text-white">
  <img src="{{ asset('images/nurses-team.png') }}" alt="{{ __('site.bewerber.hero.slide1_alt') }}" class="hero-slide" decoding="async">
  <img src="{{ asset('images/image1.jpeg') }}" alt="" class="hero-slide" decoding="async">
  <img src="{{ asset('images/image2.jpeg') }}" alt="" class="hero-slide" decoding="async">
  <div class="absolute inset-0 bg-gradient-to-br from-navy-deep/95 via-navy/85 to-navy/60" aria-hidden="true"></div>
  <div class="relative mx-auto w-full max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
    <div class="rise max-w-2xl">
      <h1 class="font-display text-4xl font-bold leading-[1.08] tracking-tight text-balance sm:text-5xl">{{ __('site.bewerber.hero.title') }}</h1>
      <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/85 sm:text-xl">{{ __('site.bewerber.hero.subtitle') }}</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-sunflower text-navy hover:bg-white focus-visible:outline-sunflower" href="#fachkraefte">{{ __('site.bewerber.hero.cta_primary') }}</a>
        <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border-2 border-white/70 text-white hover:bg-white hover:text-navy focus-visible:outline-white" href="#ausbildung">{{ __('site.bewerber.hero.cta_secondary') }}</a>
      </div>
    </div>
  </div>
</section>

<section id="fachkraefte" class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-12 lg:grid-cols-12">
      <div class="lg:col-span-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance">{{ __('site.bewerber.skilled.title') }}</h2>
        <p class="text-lg leading-relaxed text-ink mt-4">{{ __('site.bewerber.skilled.intro') }}</p>
        <div class="mt-5">
          <ul class="space-y-3 text-lg leading-relaxed text-ink">
            @foreach (__('site.bewerber.skilled.requirements') as $requirement)
              <li class="flex gap-3">
                <x-check-icon />
                <span>{{ $requirement }}</span>
              </li>
            @endforeach
          </ul>
        </div>
        <p class="text-lg leading-relaxed text-ink mt-8">{{ __('site.bewerber.skilled.other_intro') }}</p>
        <ul class="mt-4 flex flex-wrap gap-2.5">
          @foreach (__('site.bewerber.skilled.professions') as $profession)
            <li class="rounded-full border border-line bg-white px-4 py-2 font-medium text-navy">{{ $profession }}</li>
          @endforeach
        </ul>
        <p class="text-lg leading-relaxed text-ink mt-4">{{ __('site.bewerber.skilled.other_outro') }}</p>
      </div>

      <div class="lg:col-span-6">
        <div class="rounded-2xl bg-mist p-7 sm:p-9">
          <h3 class="font-display text-xl font-semibold leading-snug text-navy !text-2xl">{{ __('site.bewerber.apply.title') }}</h3>
          <p class="text-lg leading-relaxed text-ink mt-3">{{ __('site.bewerber.apply.intro') }}</p>
          <ul class="mt-4 space-y-2 text-lg">
            @foreach (__('site.bewerber.apply.documents') as $document)
              <li class="flex gap-3">
                <x-check-icon />
                <span>{{ $document }}</span>
              </li>
            @endforeach
          </ul>
          <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-navy text-white hover:bg-navy-deep focus-visible:outline-navy mt-7" href="mailto:kontakt@mi-recruiting.com?subject=Bewerbung">kontakt@mi-recruiting.com</a>
          <p class="mt-5 leading-relaxed text-muted">{{ __('site.bewerber.apply.note') }}</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="ausbildung" class="bg-navy py-16 text-white sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 grid gap-12 lg:grid-cols-12">
    <div class="lg:col-span-6">
      <h2 class="font-display text-3xl font-bold leading-tight tracking-tight text-balance sm:text-4xl">{{ __('site.bewerber.apprenticeship.title') }}</h2>
      <p class="mt-5 text-lg leading-relaxed text-white/85">{{ __('site.bewerber.apprenticeship.p1') }}</p>
      <p class="mt-5 text-lg leading-relaxed text-white/85">{{ __('site.bewerber.apprenticeship.p2') }}</p>
      <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-sunflower text-navy hover:bg-white focus-visible:outline-sunflower mt-8" href="mailto:kontakt@mi-recruiting.com?subject=Bewerbung%20Ausbildung">{{ __('site.bewerber.apprenticeship.cta') }}</a>
    </div>
    <div class="lg:col-span-6">
      <p class="font-display text-xl font-semibold">{{ __('site.bewerber.apprenticeship.list_title') }}</p>
      <ul class="mt-5 grid gap-3 sm:grid-cols-2">
        @foreach (__('site.bewerber.apprenticeship.professions') as $profession)
          <li class="rounded-xl border border-white/20 bg-white/10 px-4 py-3 font-medium">{{ $profession }}</li>
        @endforeach
      </ul>
    </div>
  </div>
</section>

<section class="py-12 sm:py-16">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="overflow-hidden rounded-2xl">
      <img src="{{ asset('images/cpr-training.jpg') }}" alt="{{ __('site.bewerber.training_alt') }}" class="max-h-[26rem] w-full object-cover" loading="lazy" decoding="async">
    </div>
  </div>
</section>

<x-cta-banner
  :title="__('site.bewerber.cta.title')"
  :text="__('site.bewerber.cta.text')"
  :primaryLabel="__('site.bewerber.cta.primary_label')"
/>
@endsection

@extends('layouts.app')

@section('title', __('site.academy.title'))
@section('meta_description', __('site.academy.description'))

@section('content')
<section class="relative isolate overflow-hidden bg-navy text-white">
  <div class="relative mx-auto w-full max-w-6xl px-5 py-16 sm:px-8 sm:py-24">
    <div class="grid items-center gap-12 md:grid-cols-12">
      <div class="rise md:col-span-5">
        <h1 class="font-display text-4xl font-bold leading-[1.08] tracking-tight text-balance sm:text-5xl">{{ __('site.academy.hero.title') }}</h1>
        <p class="mt-6 text-lg leading-relaxed text-white/85 sm:text-xl">{{ __('site.academy.hero.subtitle') }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
          <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-sunflower text-navy hover:bg-white focus-visible:outline-sunflower" href="mailto:contact@moay-academy.com">contact@moay-academy.com</a>
        </div>
      </div>
      <div class="rise md:col-span-7">
        <div class="relative">
          <div class="absolute inset-0 translate-x-3 translate-y-3 border-2 border-sunflower" aria-hidden="true"></div>
          <div class="relative overflow-hidden rounded-2xl bg-mist shadow-[0_30px_60px_-35px_rgba(0,0,0,.75)]">
            <img src="{{ asset('images/classroom.jpg') }}" alt="{{ __('site.academy.hero.image_alt') }}" class="block h-auto w-full" decoding="async">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid items-center gap-12 lg:grid-cols-12">
      <div class="space-y-5 lg:col-span-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance">{{ __('site.academy.levels.title') }}</h2>
        <p class="text-lg leading-relaxed text-ink">{{ __('site.academy.levels.p1') }}</p>
        <p class="text-lg leading-relaxed text-ink">{{ __('site.academy.levels.p2') }}</p>
      </div>
      <div class="lg:col-span-6">
        <ol class="flex items-end gap-2" aria-label="A1, A2, B1, B2">
          <li class="flex h-20 flex-1 items-end justify-center rounded-t-xl bg-navy text-white pb-3 font-display text-2xl font-bold">A1</li>
          <li class="flex h-28 flex-1 items-end justify-center rounded-t-xl bg-navy text-white pb-3 font-display text-2xl font-bold">A2</li>
          <li class="flex h-36 flex-1 items-end justify-center rounded-t-xl bg-navy text-white pb-3 font-display text-2xl font-bold">B1</li>
          <li class="flex h-44 flex-1 items-end justify-center rounded-t-xl bg-sunflower text-navy pb-3 font-display text-2xl font-bold">B2</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="pt-16 sm:pt-20 pb-4">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="overflow-hidden rounded-2xl">
      <img src="{{ asset('images/video-class.png') }}" alt="{{ __('site.academy.video_alt') }}" class="max-h-[24rem] w-full object-cover" loading="lazy" decoding="async">
    </div>
  </div>
</section>

<section class="bg-mist py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance max-w-2xl">{{ __('site.academy.why.title') }}</h2>
    <p class="text-lg leading-relaxed text-ink mt-4 max-w-2xl">{{ __('site.academy.why.subtitle') }}</p>
    <ul class="mt-10 grid gap-x-8 gap-y-10 md:grid-cols-2 lg:grid-cols-3">
      @foreach (__('site.academy.why.items') as $item)
        <li class="border-t-4 border-orange pt-5">
          <h3 class="font-display text-xl font-semibold leading-snug text-navy">{{ $item['title'] }}</h3>
          <p class="mt-2 text-lg leading-relaxed">{{ $item['text'] }}</p>
        </li>
      @endforeach
    </ul>
  </div>
</section>

<x-cta-banner
  :title="__('site.academy.cta.title')"
  :text="__('site.academy.cta.text')"
  :primaryLabel="__('site.academy.cta.primary_label')"
/>
@endsection

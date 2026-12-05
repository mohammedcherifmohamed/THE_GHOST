@extends('layouts.app')

@section('title', __('site.unternehmen.title'))
@section('meta_description', __('site.unternehmen.description'))

@section('content')
<section class="relative isolate overflow-hidden bg-navy text-white">
  <img src="{{ asset('images/handshake.png') }}" alt="{{ __('site.unternehmen.hero.image_alt') }}" class="absolute inset-0 h-full w-full object-cover object-center" decoding="async">
  <div class="absolute inset-0 bg-gradient-to-br from-navy-deep/95 via-navy/85 to-navy/60" aria-hidden="true"></div>
  <div class="relative mx-auto w-full max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
    <div class="rise max-w-2xl">
      <h1 class="font-display text-4xl font-bold leading-[1.08] tracking-tight text-balance sm:text-5xl">{{ __('site.unternehmen.hero.title') }}</h1>
      <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/85 sm:text-xl">{{ __('site.unternehmen.hero.subtitle') }}</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-sunflower text-navy hover:bg-white focus-visible:outline-sunflower" href="#anfrage">{{ __('site.unternehmen.hero.cta') }}</a>
      </div>
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
      <div class="space-y-5 lg:col-span-7">
        <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance">{{ __('site.unternehmen.intro.title') }}</h2>
        @foreach (__('site.unternehmen.intro.paragraphs') as $paragraph)
          <p class="text-lg leading-relaxed text-ink">{{ $paragraph }}</p>
        @endforeach
      </div>
      <div class="lg:col-span-5">
        <div class="relative mx-auto max-w-sm">
          <div class="absolute inset-0 translate-x-3 translate-y-3 border-2 border-orange" aria-hidden="true"></div>
          <div class="relative overflow-hidden bg-mist">
            <img src="{{ asset('images/globe.jpg') }}" alt="{{ __('site.unternehmen.intro.image_alt') }}" class="block h-auto w-full" loading="lazy" decoding="async">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-mist py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance max-w-2xl">{{ __('site.unternehmen.benefits.title') }}</h2>
    <p class="text-lg leading-relaxed text-ink mt-4 max-w-2xl font-medium">{{ __('site.unternehmen.benefits.subtitle') }}</p>
    <div class="mt-10 grid gap-6 lg:grid-cols-3">
      @foreach (__('site.unternehmen.benefits.cards') as $card)
        <div class="rounded-2xl bg-white p-7">
          <h3 class="font-display text-xl font-semibold leading-snug text-navy">{{ $card['title'] }}</h3>
          <p class="mt-3 leading-relaxed text-ink">{{ $card['text'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance max-w-2xl">{{ __('site.unternehmen.who.title') }}</h2>
    <div class="mt-12 grid gap-14 lg:grid-cols-2">
      @foreach (__('site.unternehmen.who.items') as $item)
        <article>
          <div class="overflow-hidden rounded-2xl">
            <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}" class="aspect-[16/10] w-full object-cover" loading="lazy" decoding="async">
          </div>
          <h3 class="font-display text-xl font-semibold leading-snug text-navy mt-6 !text-2xl">{{ $item['title'] }}</h3>
          @foreach ($item['paragraphs'] as $paragraph)
            <p class="text-lg leading-relaxed text-ink mt-3">{{ $paragraph }}</p>
          @endforeach
        </article>
      @endforeach
    </div>
  </div>
</section>

<section class="bg-mist py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-12 lg:grid-cols-12">
      <div class="lg:col-span-4 lg:sticky lg:top-24 lg:self-start">
        <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance">{{ __('site.unternehmen.services.title') }}</h2>
        <div class="mt-6 rounded-2xl border-2 border-raspberry bg-white p-6">
          <p class="font-semibold text-raspberry">{{ __('site.unternehmen.services.badge_title') }}</p>
          <p class="mt-2 leading-relaxed">{{ __('site.unternehmen.services.badge_text') }}</p>
        </div>
      </div>

      <ol class="relative lg:col-span-8 before:absolute before:left-5 before:top-2 before:h-[calc(100%-1rem)] before:w-0.5 before:bg-line before:content-['']">
        @foreach (__('site.unternehmen.services.steps') as $step)
          <li class="relative pb-10 pl-14 last:pb-0">
            <span class="absolute left-0 top-0 grid size-10 place-items-center rounded-full bg-raspberry font-display text-lg font-bold text-white" aria-hidden="true">{{ $loop->iteration }}</span>
            <h3 class="font-display text-xl font-semibold leading-snug text-navy !text-2xl">{{ $step['title'] }}</h3>
            <div class="mt-4">
              <ul class="space-y-3 text-lg leading-relaxed text-ink">
                @foreach ($step['items'] as $serviceItem)
                  <li class="flex gap-3">
                    <x-check-icon />
                    <span>{{ $serviceItem }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </div>
</section>

<section id="anfrage" class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-12 lg:grid-cols-12">
      <div class="lg:col-span-5">
        <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance">{{ __('site.unternehmen.inquiry.title') }}</h2>
        <p class="text-lg leading-relaxed text-ink mt-4">{{ __('site.unternehmen.inquiry.text') }}</p>
        <p class="mt-6 text-lg font-semibold">{{ __('site.unternehmen.inquiry.email_label') }} <a class="text-raspberry underline" href="mailto:info@mi-recruiting.com">info@mi-recruiting.com</a></p>
      </div>
      <div class="lg:col-span-7">
        <x-mail-form prefix="u" />
      </div>
    </div>
  </div>
</section>
@endsection

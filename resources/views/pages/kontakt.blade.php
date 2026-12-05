@extends('layouts.app')

@section('title', __('site.kontakt.title'))
@section('meta_description', __('site.kontakt.description'))

@section('content')
<section class="overflow-hidden bg-navy text-white">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 grid items-center gap-10 pb-14 pt-12 sm:pb-20 sm:pt-16 md:grid-cols-12">
    <div class="rise md:col-span-9">
      <h1 class="font-display text-4xl font-bold leading-[1.08] tracking-tight text-balance sm:text-5xl">{{ __('site.kontakt.hero.title') }}</h1>
      <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/85 sm:text-xl">{{ __('site.kontakt.hero.subtitle') }}</p>
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-12 lg:grid-cols-12">
      <dl class="lg:col-span-4">
        <div class="border-t border-line py-4">
          <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.email') }}</dt>
          <dd class="mt-1 text-lg font-medium text-ink"><a class="text-raspberry underline" href="mailto:kontakt@mi-recruiting.com">kontakt@mi-recruiting.com</a></dd>
        </div>
        <div class="border-t border-line py-4">
          <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.phone') }}</dt>
          <dd class="mt-1 text-lg font-medium text-ink"><a class="text-raspberry underline" href="tel:+4915511311390">+49 15511311390</a><br><a class="text-raspberry underline" href="https://wa.me/4915510469603">+49 15510469603 (WhatsApp)</a></dd>
        </div>
        <div class="border-t border-line py-4">
          <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.address') }}</dt>
          <dd class="mt-1 text-lg font-medium text-ink">MI Recruiting<br>Arthur Gruber Str 74<br>71065 Sindelfingen</dd>
        </div>
        <div class="border-t border-line py-4">
          <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.hours') }}</dt>
          <dd class="mt-1 text-lg font-medium text-ink">{{ __('site.kontakt.labels.hours_value') }}</dd>
        </div>
        <div class="border-t border-line py-4">
          <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.website') }}</dt>
          <dd class="mt-1 text-lg font-medium text-ink">www.mi-recruiting.com</dd>
        </div>
        <div class="border-t border-line py-4">
          <dt class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.academy') }}</dt>
          <dd class="mt-1 text-lg font-medium text-ink"><a class="text-raspberry underline" href="mailto:contact@moay-academy.com">contact@moay-academy.com</a></dd>
        </div>
        <div class="border-t border-line py-4">
          <p class="text-sm font-semibold text-muted">{{ __('site.kontakt.labels.social') }}</p>
          <x-social-links variant="contact" class="mt-3" />
        </div>
      </dl>

      <div class="lg:col-span-8">
        <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance mb-8">{{ __('site.kontakt.form_title') }}</h2>
        <x-mail-form prefix="k" />
      </div>
    </div>
  </div>
</section>
@endsection

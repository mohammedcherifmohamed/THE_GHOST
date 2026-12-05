@extends('layouts.app')

@section('title', __('site.ueber_uns.title'))
@section('meta_description', __('site.ueber_uns.description'))

@push('styles')
<style>
/* ===== Galerie témoignages / Testimonial-Galerie ===== */
.mf-marquee{overflow-x:auto;overscroll-behavior-x:contain;scrollbar-width:none}
.mf-marquee::-webkit-scrollbar{display:none}
.mf-track{display:flex;width:max-content}
.mf-track:has(.mf-group + .mf-group){animation:mf-marquee-left 110s linear infinite;will-change:transform}
.mf-group{display:flex;gap:1.25rem;padding-right:1.25rem}
.mf-marquee:hover .mf-track,.mf-marquee:focus-within .mf-track{animation-play-state:paused}
@keyframes mf-marquee-left{from{transform:translate3d(0,0,0)}to{transform:translate3d(-50%,0,0)}}
@media (prefers-reduced-motion:reduce){.mf-track{animation:none!important}}
</style>
@endpush

@section('content')
<section class="relative isolate overflow-hidden bg-navy text-white">
  <img src="{{ asset('images/meeting.png') }}" alt="{{ __('site.ueber_uns.hero.image_alt') }}" class="absolute inset-0 h-full w-full object-cover object-center" decoding="async">
  <div class="absolute inset-0 bg-gradient-to-br from-navy-deep/95 via-navy/85 to-navy/60" aria-hidden="true"></div>
  <div class="relative mx-auto w-full max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
    <div class="rise max-w-2xl">
      <h1 class="font-display text-4xl font-bold leading-[1.08] tracking-tight text-balance sm:text-5xl">{{ __('site.ueber_uns.hero.title') }}</h1>
      <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/85 sm:text-xl">{{ __('site.ueber_uns.hero.subtitle') }}</p>
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
      <div class="space-y-6 lg:col-span-6">
        @foreach (__('site.ueber_uns.intro.paragraphs') as $paragraph)
          <p class="text-lg leading-relaxed text-ink">{{ $paragraph }}</p>
        @endforeach
      </div>
      <div class="lg:col-span-6">
        <div class="relative mx-auto max-w-md">
          <div class="absolute inset-0 translate-x-3 translate-y-3 border-2 border-orange" aria-hidden="true"></div>
          <div class="relative overflow-hidden bg-mist">
            <img src="{{ asset('images/network-hand.jpg') }}" alt="{{ __('site.ueber_uns.intro.image_alt') }}" class="block h-auto w-full" loading="lazy" decoding="async">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="overflow-hidden bg-mist py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <p class="text-center font-display text-xs font-semibold uppercase tracking-[0.24em] text-navy/60">{{ __('site.ueber_uns.gallery.eyebrow') }}</p>
    <h2 class="mt-3 text-center font-display text-3xl font-bold leading-tight tracking-tight text-navy sm:text-4xl">{{ __('site.ueber_uns.gallery.title') }}</h2>
    <p class="mx-auto mt-4 max-w-2xl text-center text-lg leading-relaxed text-muted">{{ __('site.ueber_uns.gallery.subtitle') }}</p>
  </div>
  <div class="mt-10">
    <div class="mf-marquee">
      <div class="mf-track">
        <div class="mf-group">
          @foreach (__('site.ueber_uns.gallery.items') as $item)
            <figure class="w-[280px] shrink-0 rounded-2xl border border-line/70 bg-paper p-3 shadow-[0_18px_36px_-30px_rgba(17,22,44,.5)] sm:w-[clamp(300px,30vw,520px)]">
              <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}" class="h-52 w-full rounded-xl object-cover sm:h-64" loading="lazy" decoding="async">
            </figure>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
(function(){
  document.querySelectorAll('.mf-track').forEach(function(track){
    var group=track.querySelector('.mf-group');
    if(!group) return;
    var clone=group.cloneNode(true);
    clone.setAttribute('aria-hidden','true');
    Array.prototype.forEach.call(clone.querySelectorAll('a,button,input,select,textarea'),function(el){el.setAttribute('tabindex','-1');});
    track.appendChild(clone);
  });
})();
</script>
@endpush

@extends('layouts.app')

@section('title', __('site.home.title'))
@section('meta_description', __('site.home.description'))

@push('styles')
<style>
/* ===== Hero entrance sequence ===== */
.rise.hero-seq{animation:none}
@keyframes hero-from-top{from{opacity:0;transform:translateY(-46px)}to{opacity:1;transform:none}}
@keyframes hero-from-top-sm{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:none}}
@keyframes hero-from-left{from{opacity:0;transform:translateX(-64px)}to{opacity:1;transform:none}}
@keyframes hero-fade-in{from{opacity:0}to{opacity:1}}
.hero-t1{animation:hero-from-top .85s cubic-bezier(.2,.7,.2,1) .1s both}
.hero-t2{animation:hero-from-top-sm .75s cubic-bezier(.2,.7,.2,1) .5s both}
.hero-t3{animation:hero-from-top-sm .75s cubic-bezier(.2,.7,.2,1) .7s both}
.hero-btn{animation:hero-from-left .8s cubic-bezier(.2,.7,.2,1) 1s both}
.hero-fade{animation:hero-fade-in 1s ease 1.4s both}
@media (prefers-reduced-motion:reduce){.hero-t1,.hero-t2,.hero-t3,.hero-btn,.hero-fade{animation:none}}

/* ===== Nos partenaires / Unsere Partner ===== */
[data-partners] .partner-slide{position:absolute;top:50%;left:50%;height:100%;width:min(82%,400px);margin:0;display:flex;flex-direction:column;overflow:hidden;border:1px solid rgba(17,22,44,.1);border-radius:1rem;background:#fff;box-shadow:0 30px 60px -40px rgba(17,22,44,.45);transform:translate(-50%,-50%) scale(.86);opacity:0;transition:transform .75s cubic-bezier(.2,.7,.2,1),opacity .55s ease;pointer-events:none}
[data-partners] .partner-slide img{display:block;flex:1 1 auto;min-height:0;width:100%;object-fit:contain;padding:1.75rem 2.5rem}
[data-partners] .partner-slide.is-active{transform:translate(-50%,-50%) scale(1);opacity:1;z-index:2;pointer-events:auto}
[data-partners] .partner-slide.is-prev{transform:translate(-168%,-50%) scale(.86);opacity:0;z-index:1}
[data-partners] .partner-slide.is-next{transform:translate(68%,-50%) scale(.86);opacity:0;z-index:1}
[data-partners] .dot{height:.625rem;width:.625rem;border:0;border-radius:9999px;background:#c9ccd8;padding:0;cursor:pointer;transition:background-color .25s ease,transform .25s ease}
[data-partners] .dot:hover{background:#9aa0b4}
[data-partners] .dot[aria-pressed="true"]{background:var(--color-orange);transform:scale(1.3)}
[data-partners] .dot:focus-visible{outline:2px solid var(--color-navy);outline-offset:3px}

/* ===== Témoignages / Kundenstimmen ===== */
.mf-marquee{overflow-x:auto;overscroll-behavior-x:contain;scrollbar-width:none}
.mf-marquee::-webkit-scrollbar{display:none}
.mf-track{display:flex;width:max-content}
.mf-track:has(.mf-group + .mf-group){animation:mf-marquee-left 55s linear infinite;will-change:transform}
.mf-group{display:flex;gap:1.25rem;padding-right:1.25rem}
.mf-marquee:hover .mf-track,.mf-marquee:focus-within .mf-track{animation-play-state:paused}
@keyframes mf-marquee-left{from{transform:translate3d(0,0,0)}to{transform:translate3d(-50%,0,0)}}
@media (prefers-reduced-motion:reduce){.mf-track{animation:none!important}}
</style>
@endpush

@section('content')
<section class="relative isolate overflow-hidden bg-navy text-white">
  <img src="{{ asset('images/hero-team.jpg') }}" alt="{{ __('site.home.hero.image_alt') }}" class="absolute inset-0 h-full w-full object-cover" decoding="async">
  <div class="absolute inset-0 bg-gradient-to-br from-navy-deep/95 via-navy/85 to-navy/60" aria-hidden="true"></div>
  <div class="relative w-full px-5 py-12 sm:px-8 sm:py-16">
    <div class="rise hero-seq">
      <h1 class="hero-t1 mt-3 text-center font-display text-4xl font-bold leading-[1.06] tracking-tight text-white text-balance sm:text-6xl">{{ __('site.home.hero.h1') }}</h1>
      <h2 class="hero-t2 mt-5 text-center text-xl font-semibold leading-relaxed text-white/90">{!! nl2br(e(__('site.home.hero.h2'))) !!}</h2>
      <h2 class="hero-t3 mt-3 text-center text-xl font-semibold leading-relaxed text-white/80">{{ __('site.home.hero.h3') }}</h2>
      <div class="hero-btn mt-7 flex flex-wrap justify-center gap-3">
        <a class="inline-flex items-center justify-center rounded-full bg-sunflower px-6 py-3 font-semibold text-navy transition-colors hover:bg-orange hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="{{ route('unternehmen') }}">{{ __('site.home.hero.cta') }}</a>
      </div>
      <div class="hero-fade mt-8 space-y-3 text-center text-lg leading-relaxed text-white/85">
        @foreach (__('site.home.hero.paragraphs') as $paragraph)
          <h3 class="text-lg font-bold leading-relaxed text-white/85">{{ $paragraph }}</h3>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section class="bg-navy py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <h2 class="text-center font-display text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">{{ __('site.home.why.title') }}</h2>
    <p class="mx-auto mt-4 max-w-2xl text-center text-lg leading-relaxed text-white/75">{{ __('site.home.why.subtitle') }}</p>

    <div class="mt-10 grid gap-5 sm:grid-cols-2">
      @foreach (__('site.home.why.cards') as $card)
        <div class="rounded-2xl bg-paper p-6 sm:p-7">
          <div class="flex items-center gap-4">
            <span class="inline-block shrink-0 rounded-full bg-sunflower p-3">
              @switch($card['icon'])
                @case('users')
                  <svg class="size-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                  @break
                @case('languages')
                  <svg class="size-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg>
                  @break
                @case('handshake')
                  <svg class="size-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg>
                  @break
                @case('heart')
                  <svg class="size-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.79 0l2.96 2.66"/><path d="m18 15-2-2"/><path d="m15 18-2-2"/></svg>
                  @break
              @endswitch
            </span>
            <h3 class="text-xl font-bold text-navy">{{ $card['title'] }}</h3>
          </div>
          <p class="mt-3 leading-relaxed text-muted">{{ $card['text'] }}</p>
        </div>
      @endforeach
    </div>

    <p class="mx-auto mt-12 max-w-3xl text-center text-2xl font-bold leading-snug text-white sm:text-3xl">{{ __('site.home.why.closing') }}</p>
    <div class="mt-7 flex justify-center">
      <a class="inline-flex items-center justify-center rounded-full bg-sunflower px-8 py-4 font-semibold text-navy" href="{{ route('kontakt') }}">{{ __('site.home.why.cta') }}</a>
    </div>
  </div>
</section>

<section class="bg-paper py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <h2 class="text-center font-display text-4xl font-bold leading-tight tracking-tight text-navy sm:text-5xl">{{ __('site.home.partners.title') }}</h2>
    <p class="mx-auto mt-4 max-w-2xl text-center text-lg leading-relaxed text-muted">{{ __('site.home.partners.subtitle') }}</p>
  </div>
  @php
    $slides = __('site.home.partners.slides');
  @endphp
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8" data-partners>
    <div class="relative mt-10 h-[190px] overflow-hidden sm:mt-12 sm:h-[230px]">
      @foreach ($slides as $slide)
        @php
          $slideClass = match ($loop->index) {
              0 => 'partner-slide is-active',
              1 => 'partner-slide is-next',
              2 => 'partner-slide is-prev',
              default => 'partner-slide',
          };
        @endphp
        <figure class="{{ $slideClass }}">
          <img src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}" decoding="async">
        </figure>
      @endforeach
    </div>
    <div class="mt-6 flex justify-center gap-2">
      @foreach ($slides as $slide)
        <button type="button" class="dot" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="{{ __('site.home.partners.dot_label', ['index' => $loop->iteration, 'total' => $loop->count]) }}"></button>
      @endforeach
    </div>
  </div>
</section>

<section class="bg-mist py-16 sm:py-24">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
    <p class="text-center font-display text-xs font-semibold uppercase tracking-[0.24em] text-navy/60">{{ __('site.home.testimonials.eyebrow') }}</p>
    <h2 class="mt-3 text-center font-display text-3xl font-bold leading-tight tracking-tight text-navy sm:text-4xl">{{ __('site.home.testimonials.title') }}</h2>
    <p class="mx-auto mt-4 max-w-2xl text-center text-lg leading-relaxed text-muted">{{ __('site.home.testimonials.subtitle') }}</p>
  </div>
  <div class="mt-10">
    <div class="mf-marquee">
      <div class="mf-track">
        <div class="mf-group">
          @foreach (__('site.home.testimonials.items') as $item)
            <article class="w-[280px] shrink-0 rounded-2xl border border-line/70 bg-paper p-6 shadow-[0_18px_36px_-30px_rgba(17,22,44,.5)] sm:w-[clamp(320px,32vw,620px)]">
              <div class="flex items-center gap-3">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-navy text-sm font-semibold text-white" aria-hidden="true">{{ $item['initials'] }}</span>
                <span class="block">
                  <span class="block text-sm font-semibold text-navy">{{ $item['name'] }}</span>
                  <span class="block text-sm text-muted">{{ $item['role'] }}</span>
                </span>
              </div>
              <p class="mt-4 text-sunflower tracking-[0.2em]" aria-hidden="true">★★★★★</p>
              <blockquote class="mt-3 text-sm leading-relaxed text-ink sm:text-base">{{ $item['quote'] }}</blockquote>
            </article>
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

  var root=document.querySelector('[data-partners]');
  if(!root) return;
  var slides=root.querySelectorAll('.partner-slide');
  var dots=root.querySelectorAll('.dot');
  if(slides.length<2) return;
  var n=slides.length,i=0,timer=null;
  var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function render(){
    Array.prototype.forEach.call(slides,function(s){s.classList.remove('is-active','is-prev','is-next');});
    slides[i].classList.add('is-active');
    slides[(i+1)%n].classList.add('is-next');
    slides[(i+n-1)%n].classList.add('is-prev');
    Array.prototype.forEach.call(dots,function(d,k){d.setAttribute('aria-pressed',k===i?'true':'false');});
  }
  function go(k){i=(k+n)%n;render();}
  function start(){if(reduce||timer)return;timer=setInterval(function(){go(i+1);},4500);}
  function stop(){if(timer){clearInterval(timer);timer=null;}}

  Array.prototype.forEach.call(dots,function(d,k){
    d.addEventListener('click',function(){go(k);stop();start();});
  });
  root.addEventListener('mouseenter',stop);
  root.addEventListener('mouseleave',start);
  root.addEventListener('focusin',stop);
  root.addEventListener('focusout',start);
  render();
  start();
})();
</script>
@endpush

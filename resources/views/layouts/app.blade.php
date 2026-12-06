<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'MI Recruiting')</title>
<link rel="icon" type="image/jpeg" href="{{ asset('images/logo2.jpeg') }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo2.jpeg') }}">
<meta name="description" content="@yield('meta_description', '')">
<style>
@font-face{font-family:'Bricolage Grotesque';src:url('{{ asset('fonts/bricolage-grotesque-latin-wght-normal.woff2') }}') format('woff2');font-weight:200 800;font-display:swap}
@font-face{font-family:'Figtree';src:url('{{ asset('fonts/figtree-latin-wght-normal.woff2') }}') format('woff2');font-weight:300 900;font-display:swap}
html{scroll-behavior:smooth;scroll-padding-top:5rem}
body{background:#fff}
@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
</style>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.4"></script>
<style type="text/tailwindcss">
@theme{
  --color-navy:#11162C; --color-navy-deep:#090C19; --color-sunflower:#EAAE40;
  --color-orange:#DE722A; --color-raspberry:#C02A4D; --color-mist:#d4cfcb;
  --color-paper:#fff; --color-ink:#11162C; --color-muted:#4A5168; --color-line:#D8DCE8;
  --font-display:'Bricolage Grotesque',ui-sans-serif,system-ui,sans-serif;
  --font-sans:'Figtree',ui-sans-serif,system-ui,sans-serif;
}
@layer base{
  body{font-family:var(--font-sans);color:var(--color-ink);-webkit-font-smoothing:antialiased}
  :focus-visible{outline:2px solid var(--color-navy);outline-offset:2px}
  button{cursor:pointer}
}
@layer components{
  .langbtn{color:var(--color-ink)}
  .langbtn[aria-pressed="true"]{background:var(--color-navy);color:#fff}
  .navlink[aria-current="page"]{color:var(--color-navy);box-shadow:inset 0 -3px 0 var(--color-orange)}
  .rise{animation:rise .8s cubic-bezier(.2,.7,.2,1) both}
  .hero-pic{animation:grow 1.1s cubic-bezier(.2,.7,.2,1) .15s both}
  @keyframes rise{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:none}}
  @keyframes grow{from{clip-path:inset(35% 0 0 0);opacity:0}to{clip-path:inset(0 0 0 0);opacity:1}}
  @media (prefers-reduced-motion:reduce){.rise,.hero-pic{animation:none}}
  .legal{overflow-wrap:anywhere;hyphens:auto}
  .legal h2{font-family:var(--font-display);font-weight:700;font-size:1.6rem;line-height:1.2;color:var(--color-navy);margin-top:3rem}
  .legal h3{font-weight:700;font-size:1.15rem;color:var(--color-ink);margin-top:1.75rem}
  .legal p,.legal li{font-size:1.05rem;line-height:1.75}
  .legal p{margin-top:.8rem}
  .legal ul,.legal ol{margin-top:.8rem;padding-left:1.4rem}
  .legal ul{list-style:disc} .legal ol{list-style:decimal}
  .legal li{margin-top:.35rem}
  .legal a{color:var(--color-raspberry);text-decoration:underline}
}
</style>
<style>
/* ===== Motion & micro-interactions ===== */
@keyframes mf-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes mf-zoom{0%,100%{transform:scale(1)}50%{transform:scale(1.045)}}
@keyframes mf-drift{0%,100%{transform:translate3d(0,0,0) scale(1)}50%{transform:translate3d(14px,-18px,0) scale(1.08)}}
@keyframes mf-shine{0%{background-position:0% 50%}100%{background-position:200% 50%}}
@keyframes mf-pulse{0%,100%{box-shadow:0 0 0 0 rgba(222,114,42,.45)}70%{box-shadow:0 0 0 14px rgba(222,114,42,0)}}
.reveal{opacity:0;transform:translateY(26px);transition:opacity .7s cubic-bezier(.2,.7,.2,1),transform .7s cubic-bezier(.2,.7,.2,1)}
.reveal.is-visible{opacity:1;transform:none}
#mf-progress{position:fixed;left:0;top:0;height:3px;width:0;z-index:60;pointer-events:none;background:linear-gradient(90deg,var(--color-orange),var(--color-raspberry),var(--color-sunflower));transition:width .12s linear}
header{transition:box-shadow .3s ease}
header.mf-scrolled{box-shadow:0 12px 30px -22px rgba(17,22,44,.65)}
.navlink{position:relative}
.navlink::after{content:"";position:absolute;left:0;right:0;bottom:.3rem;height:2px;background:var(--color-orange);transform:scaleX(0);transform-origin:left;transition:transform .3s ease}
.navlink:hover::after{transform:scaleX(1)}
header a[aria-label="MI Recruiting"] img{transition:transform .35s ease}
header a[aria-label="MI Recruiting"]:hover img{transform:rotate(-3deg) scale(1.05)}
.langbtn{transition:background-color .25s ease,color .25s ease}
.langbtn:hover{background:var(--color-mist)}
main a.inline-flex{transition:transform .25s ease,box-shadow .25s ease,background-color .25s ease,color .25s ease}
main a.inline-flex:hover{transform:translateY(-2px);box-shadow:0 14px 26px -16px rgba(17,22,44,.55)}
main a.inline-flex:active{transform:translateY(0) scale(.98)}
main .rounded-2xl{transition:transform .35s ease,box-shadow .35s ease,border-color .35s ease}
main .rounded-2xl:not(.overflow-hidden):hover{transform:translateY(-5px);box-shadow:0 22px 45px -30px rgba(17,22,44,.45)}
main article{transition:transform .35s ease}
main article:hover{transform:translateY(-4px)}
main article img{transition:transform .6s cubic-bezier(.2,.7,.2,1)}
main article:hover img{transform:scale(1.05)}
main a.group{transition:transform .35s ease}
main a.group:hover{transform:translateY(-6px)}
main a.group img{transition:transform .55s cubic-bezier(.2,.7,.2,1)}
main a.group:hover img{transform:scale(1.07)}
main li.rounded-full,main li.rounded-xl{transition:transform .25s ease,border-color .25s ease,background-color .25s ease}
main li.rounded-full:hover,main li.rounded-xl:hover{transform:translateY(-2px);border-color:var(--color-orange)}
main li > svg{transition:transform .25s ease}
main li:hover > svg{transform:translateX(3px)}
main section.bg-navy{position:relative;overflow:hidden;isolation:isolate}
main section.bg-navy::before,main section.bg-navy::after{content:"";position:absolute;z-index:-1;border-radius:9999px;filter:blur(70px);opacity:.2;pointer-events:none;animation:mf-drift 14s ease-in-out infinite}
main section.bg-navy::before{width:28rem;height:28rem;top:-12rem;right:-8rem;background:var(--color-orange)}
main section.bg-navy::after{width:22rem;height:22rem;bottom:-12rem;left:-7rem;background:var(--color-raspberry);animation-delay:-7s}
main section.bg-sunflower{background-image:linear-gradient(110deg,var(--color-sunflower) 0%,#f4c66f 45%,var(--color-sunflower) 90%);background-size:200% 100%;animation:mf-shine 16s linear infinite}
.hero-pic .absolute.inset-0{animation:mf-drift 9s ease-in-out infinite}
.hero-pic img{animation:mf-zoom 8s ease-in-out infinite}
main a.inline-flex.bg-sunflower{animation:mf-pulse 3.6s ease-out infinite}
@media (prefers-reduced-motion:reduce){
  .reveal{opacity:1!important;transform:none!important;transition:none!important}
  main section.bg-navy::before,main section.bg-navy::after,.hero-pic .absolute.inset-0,.hero-pic img,main a.inline-flex.bg-sunflower,main section.bg-sunflower{animation:none!important}
}
</style>
@stack('styles')
</head>
<body class="bg-paper">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-50 focus:rounded focus:bg-sunflower focus:px-4 focus:py-2 focus:font-semibold focus:text-navy">{{ __('site.layout.skip_to_content') }}</a>

@include('partials.header')

<main id="main">
  @yield('content')
</main>

@include('partials.footer')

<script>
(function(){
  var mb=document.getElementById('menu-btn'),menu=document.getElementById('menu'),nav=document.getElementById('primary-nav');

  function closeMenu(){
    if(!menu) return;
    menu.classList.add('hidden');
    if(mb) mb.setAttribute('aria-expanded','false');
  }

  if(mb&&menu){
    mb.addEventListener('click',function(){
      var open=menu.classList.toggle('hidden')===false;
      mb.setAttribute('aria-expanded',String(open));
    });
  }

  if(nav&&mb&&menu){
    var navLinks=Array.prototype.slice.call(nav.querySelectorAll('[data-priority-link]'));
    var total=navLinks.length;
    var desktop=window.matchMedia('(min-width: 1024px)');

    function fitCount(){
      navLinks.forEach(function(a){a.classList.remove('hidden');});
      var gap=parseFloat(getComputedStyle(nav).columnGap)||0;
      var widths=navLinks.map(function(a){return a.getBoundingClientRect().width;});
      var available=nav.clientWidth;
      var used=widths.reduce(function(sum,w){return sum+w;},0)+gap*Math.max(0,total-1);
      var count=total;
      while(count>0&&used>available+1){
        used-=widths[count-1]+(count>1?gap:0);
        count--;
      }
      return count;
    }

    function layoutNav(){
      var visible=0;
      if(desktop.matches){
        mb.classList.add('hidden');
        visible=fitCount();
        if(visible<total){
          mb.classList.remove('hidden');
          visible=fitCount();
        }
      }
      navLinks.forEach(function(a,i){a.classList.toggle('hidden',i>=visible);});
      mb.classList.toggle('hidden',visible>=total);
      if(visible>=total) closeMenu();
    }

    layoutNav();
    window.addEventListener('resize',layoutNav);
    window.addEventListener('load',layoutNav);
    if(document.fonts&&document.fonts.ready){document.fonts.ready.then(layoutNav);}
  }

  var y=document.getElementById('year');if(y)y.textContent=new Date().getFullYear();

  var formStrings={{ Js::from(__('site.layout.form_strings')) }};
  document.querySelectorAll('form[data-mailform]').forEach(function(f){
    var status=f.querySelector('.form-status');
    var btn=f.querySelector('button[type="submit"]');
    f.addEventListener('submit',async function(e){
      e.preventDefault();
      if(!f.checkValidity()){
        f.reportValidity();
        status.className='form-status text-base font-medium text-raspberry';
        status.textContent=formStrings.error_required;
        return;
      }
      if(btn){btn.disabled=true;btn.textContent=formStrings.sending;}
      status.className='form-status text-base font-medium text-muted';
      status.textContent=formStrings.sending;
      try{
        var tokenInput=f.querySelector('input[name="_token"]');
        var headers={'Accept':'application/json','X-Requested-With':'XMLHttpRequest'};
        if(tokenInput){headers['X-CSRF-TOKEN']=tokenInput.value;}
        var res=await fetch(f.action,{method:'POST',body:new FormData(f),headers:headers,credentials:'same-origin'});
        var data={};
        try{data=await res.json();}catch(_){}
        if(res.ok){
          if(data.redirect){
            window.location.assign(data.redirect);
            return;
          }
          status.className='form-status text-base font-medium text-navy';
          status.textContent=data.message||formStrings.success_sent;
          f.reset();
        }else if(res.status===422&&data.errors){
          var firstKey=Object.keys(data.errors)[0];
          status.className='form-status text-base font-medium text-raspberry';
          status.textContent=(firstKey&&data.errors[firstKey][0])||data.message||formStrings.error_required;
        }else if(res.status===429){
          status.className='form-status text-base font-medium text-raspberry';
          status.textContent=formStrings.error_rate_limit;
        }else{
          status.className='form-status text-base font-medium text-raspberry';
          status.textContent=data.message||formStrings.error_send;
        }
      }catch(_){
        status.className='form-status text-base font-medium text-raspberry';
        status.textContent=formStrings.error_send;
      }finally{
        if(btn){btn.disabled=false;btn.textContent=formStrings.submit;}
      }
    });
  });
})();
</script>
<script>
(function(){
  var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var bar=document.createElement('div');
  bar.id='mf-progress';
  document.body.appendChild(bar);
  var header=document.querySelector('header');
  function onScroll(){
    var d=document.documentElement;
    var max=d.scrollHeight-d.clientHeight;
    bar.style.width=(max>0?(d.scrollTop/max)*100:0)+'%';
    if(header){header.classList.toggle('mf-scrolled',d.scrollTop>8);}
  }
  window.addEventListener('scroll',onScroll,{passive:true});
  window.addEventListener('resize',onScroll);
  onScroll();
  if(reduce||!('IntersectionObserver' in window)) return;
  var io=new IntersectionObserver(function(entries){
    entries.forEach(function(e){
      if(e.isIntersecting){e.target.classList.add('is-visible');io.unobserve(e.target);}
    });
  },{threshold:.12,rootMargin:'0px 0px -8% 0px'});
  function add(el,delay){
    if(!el||el.nodeType!==1||el.classList.contains('reveal')) return;
    if(el.closest('.rise,.hero-pic')) return;
    if(el.querySelector('.legal')||el.classList.contains('legal')) return;
    if(el.getBoundingClientRect().height===0) return;
    el.style.transition='none';
    el.classList.add('reveal');
    void el.offsetWidth;
    el.style.transition='';
    el.style.transitionDelay=(delay||0)+'ms';
    io.observe(el);
    el.addEventListener('transitionend',function done(ev){
      if(ev.target!==el) return;
      if(ev.propertyName!=='transform'&&ev.propertyName!=='opacity') return;
      el.classList.remove('reveal','is-visible');
      el.style.transitionDelay='';
      el.removeEventListener('transitionend',done);
    });
  }
  document.querySelectorAll('main section').forEach(function(section){
    if(section.closest('.rise,.hero-pic')) return;
    section.querySelectorAll(':scope > div').forEach(function(w){
      var count=0;
      Array.prototype.forEach.call(w.children,function(k){
        if(!k.matches('div,article,ul,ol,form,h1,h2,h3,p,a')) return;
        if(k.children.length>1&&k.matches('.grid,[class*="grid-cols"],[class*="flex"]')){
          Array.prototype.forEach.call(k.children,function(c,i){add(c,Math.min(i*90,360));});
        }else{
          add(k,Math.min(count*90,270));count++;
        }
      });
    });
  });
  document.querySelectorAll('footer > div').forEach(function(f){add(f,0);});
})();
</script>
@stack('scripts')
</body>
</html>

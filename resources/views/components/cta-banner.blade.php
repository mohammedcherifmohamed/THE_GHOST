@props([
    'title',
    'text',
    'primaryLabel',
    'primaryHref' => route('kontakt'),
    'secondaryLabel' => 'kontakt@mi-recruiting.com',
    'secondaryHref' => 'mailto:kontakt@mi-recruiting.com',
])

<section class="bg-sunflower py-16 sm:py-20">
  <div class="mx-auto w-full max-w-6xl px-5 sm:px-8 grid items-center gap-8 md:grid-cols-12">
    <div class="md:col-span-7">
      <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-navy text-balance">{{ $title }}</h2>
      <p class="text-lg leading-relaxed text-navy/90 mt-4 max-w-prose">{{ $text }}</p>
    </div>
    <div class="flex flex-wrap gap-3 md:col-span-5 md:justify-end">
      <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-navy text-white hover:bg-navy-deep focus-visible:outline-navy" href="{{ $primaryHref }}">{{ $primaryLabel }}</a>
      <a class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border-2 border-navy text-navy hover:bg-navy hover:text-white focus-visible:outline-navy" href="{{ $secondaryHref }}">{{ $secondaryLabel }}</a>
    </div>
  </div>
</section>

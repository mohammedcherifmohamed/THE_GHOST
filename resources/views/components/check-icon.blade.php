@props(['color' => 'text-orange'])

<svg {{ $attributes->merge(['class' => "mt-1 size-5 shrink-0 {$color}"]) }} viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <path d="M4 10.5l4 4 8-9"/>
</svg>

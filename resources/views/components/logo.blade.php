@props(['light' => false])

{{-- Nexa mark: a round sage badge with a rising purple arrow ("melangkah ke depan"). Drawn as SVG so it
     stays sharp and follows the theme. Decorative; the visible name carries the meaning. --}}
<span {{ $attributes->class(['inline-flex items-center gap-2.5']) }}>
    <svg viewBox="0 0 40 40" aria-hidden="true" focusable="false" class="size-9 shrink-0">
        <circle cx="20" cy="20" r="19" class="fill-accent-soft" />
        <path d="M7.5 33C11 24.5 17 18 30 13.5" fill="none" stroke-width="3.2" stroke-linecap="round" class="stroke-brand" />
        <path d="M23.5 10.5 30.6 13.3 27.2 20" fill="none" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" class="stroke-brand" />
    </svg>
    <span @class(['font-sans text-2xl font-extrabold tracking-tight', 'text-white' => $light, 'text-brand' => ! $light])>Nexa</span>
</span>

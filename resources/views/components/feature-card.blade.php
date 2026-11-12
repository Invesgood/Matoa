@props(['icon', 'title', 'href' => null, 'tone' => 'brand'])

@php
    $iconTone = $tone === 'accent' ? 'bg-accent-soft text-accent' : 'bg-brand-soft text-brand';
@endphp

<div {{ $attributes->class(['group relative flex flex-col rounded-2xl border border-line bg-card p-6 shadow-sm transition duration-200', 'hover:-translate-y-0.5 hover:border-brand hover:shadow-md' => $href]) }}>
    <span class="grid size-12 place-items-center rounded-xl {{ $iconTone }}">
        <x-icon :name="$icon" class="size-6" />
    </span>
    <h3 class="mt-4 text-lg font-bold">
        @if ($href)
            <a href="{{ $href }}" class="after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none focus-visible:after:outline-3 focus-visible:after:outline-offset-2 focus-visible:after:outline-focus">{{ $title }}</a>
        @else
            {{ $title }}
        @endif
    </h3>
    <div class="mt-1 flex-1 text-muted">{{ $slot }}</div>
    @if ($href)
        <span class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-brand" aria-hidden="true">
            Buka <x-icon name="arrow-right" class="size-4 transition-transform duration-200 group-hover:translate-x-1" />
        </span>
    @endif
</div>

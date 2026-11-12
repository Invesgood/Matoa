@props(['variant' => 'primary', 'href' => null, 'icon' => null, 'size' => 'md'])

@php
    $variants = [
        'primary' => 'bg-brand text-brand-ink shadow-sm hover:bg-brand-strong',
        'secondary' => 'border border-line bg-card text-ink hover:border-brand hover:text-brand',
        'soft' => 'bg-brand-soft text-brand hover:bg-brand hover:text-brand-ink',
        'danger' => 'border border-danger/40 bg-card text-danger hover:bg-danger-soft',
        'ghost' => 'text-muted hover:bg-brand-soft hover:text-brand',
    ];
    $sizes = [
        'sm' => 'min-h-9 gap-1.5 rounded-lg px-3 text-sm',
        'md' => 'min-h-11 gap-2 rounded-xl px-4',
        'lg' => 'min-h-13 gap-2.5 rounded-xl px-6 text-lg',
    ];
    $classes = 'inline-flex items-center justify-center font-semibold transition-colors duration-200 disabled:cursor-not-allowed disabled:opacity-60 '
        .$sizes[$size].' '.$variants[$variant];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$classes]) }}>
        @if ($icon)<x-icon :name="$icon" />@endif
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class([$classes]) }}>
        @if ($icon)<x-icon :name="$icon" />@endif
        {{ $slot }}
    </button>
@endif

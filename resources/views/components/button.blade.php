@props(['variant' => 'primary', 'href' => null])

@php
    $classes = match ($variant) {
        'primary' => 'bg-brand text-brand-ink hover:opacity-90',
        'danger' => 'border border-danger text-danger hover:bg-brand-soft',
        default => 'border border-line bg-card hover:border-brand',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['inline-flex items-center justify-center gap-2 rounded-md px-4 py-2 font-medium', $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class(['inline-flex items-center justify-center gap-2 rounded-md px-4 py-2 font-medium disabled:opacity-60', $classes]) }}>{{ $slot }}</button>
@endif

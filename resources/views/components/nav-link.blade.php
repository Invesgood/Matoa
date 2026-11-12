@props(['href', 'active' => false, 'voice' => null, 'icon' => null])

<li>
    <a href="{{ $href }}"
        @if ($voice) data-voice-nav="{{ $voice }}" @endif
        @if ($active) aria-current="page" @endif
        {{ $attributes->class([
            'flex min-h-11 items-center gap-3 rounded-xl px-3 py-2 font-semibold transition-colors duration-200',
            'bg-brand text-brand-ink shadow-sm' => $active,
            'text-muted hover:bg-brand-soft hover:text-brand' => ! $active,
        ]) }}>
        @if ($icon)<x-icon :name="$icon" />@endif
        <span>{{ $slot }}</span>
    </a>
</li>

@props(['href', 'active' => false, 'voice' => null])

<li>
    <a href="{{ $href }}"
        @if ($voice) data-voice-nav="{{ $voice }}" @endif
        @if ($active) aria-current="page" @endif
        {{ $attributes->class(['rounded-md px-3 py-2 hover:bg-brand-soft', 'bg-brand-soft text-brand underline underline-offset-4' => $active]) }}>{{ $slot }}</a>
</li>

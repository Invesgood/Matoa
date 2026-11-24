@props(['name', 'label', 'type' => 'text', 'hint' => null, 'value' => null, 'required' => false, 'dictate' => null])

@php
    $id = 'field-'.str_replace(['.', '[', ']'], '-', $name);
    $hasError = $errors->has($name);
    $describedBy = trim(($hint ? $id.'-hint ' : '').($hasError ? $id.'-error ' : '').($dictate ? $id.'-dictate' : ''));
    $controlClasses = 'block w-full rounded-xl border bg-card px-4 py-3 text-base transition-colors duration-200 placeholder:text-muted/70 focus:border-brand focus:outline-none focus-visible:outline-3 focus-visible:outline-focus '
        .($hasError ? 'border-danger' : 'border-line');
@endphp

<div class="space-y-1.5">
    <label for="{{ $id }}" class="block font-semibold">
        {{ $label }}
        @if ($required)
            <span class="text-danger" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>
        @endif
    </label>
    @if ($hint)
        <p id="{{ $id }}-hint" class="text-sm text-muted">{{ $hint }}</p>
    @endif
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @required($required)
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            {{ $attributes->class([$controlClasses]) }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @required($required)
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            {{ $attributes->class([$controlClasses]) }}>{{ $slot }}</select>
    @elseif ($type === 'password')
        {{-- Eye button to show the password while typing (resources/js/ui.js). --}}
        <div class="relative">
            <input id="{{ $id }}" name="{{ $name }}" type="password" value="" @required($required)
                @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                @if ($hasError) aria-invalid="true" @endif
                {{ $attributes->class([$controlClasses, 'pr-14']) }}>
            <button type="button" data-password-toggle="{{ $id }}" aria-controls="{{ $id }}" aria-pressed="false" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi"
                class="absolute inset-y-0 right-1 my-auto grid size-11 place-items-center rounded-lg text-muted hover:bg-brand-soft hover:text-brand">
                <x-icon name="eye" class="size-5" data-password-show /><x-icon name="eye-off" class="hidden size-5" data-password-hide />
            </button>
        </div>
    @elseif ($dictate)
        {{-- Mic button to fill the field by speaking (resources/js/voice-input.js). --}}
        <div class="relative">
            <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required)
                @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                @if ($hasError) aria-invalid="true" @endif
                {{ $attributes->class([$controlClasses, 'pr-14']) }}>
            <button type="button" data-dictate="{{ $id }}" data-dictate-kind="{{ $dictate }}" aria-pressed="false"
                aria-label="Ucapkan {{ Str::lower($label) }}" title="Ucapkan {{ Str::lower($label) }}"
                class="absolute inset-y-0 right-1 my-auto grid size-11 place-items-center rounded-lg text-muted hover:bg-brand-soft hover:text-brand aria-pressed:bg-brand aria-pressed:text-brand-ink">
                <x-icon name="mic" class="size-5" />
            </button>
        </div>
        <p id="{{ $id }}-dictate" class="text-sm text-muted empty:hidden" aria-live="polite"></p>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" @required($required)
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            {{ $attributes->class([$controlClasses]) }}>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="flex items-center gap-1.5 text-sm font-semibold text-danger">
            <x-icon name="alert" class="size-4" />{{ $message }}
        </p>
    @enderror
</div>

@props(['name', 'label', 'type' => 'text', 'hint' => null, 'value' => null, 'required' => false])

@php
    $id = 'field-'.str_replace(['.', '[', ']'], '-', $name);
    $hasError = $errors->has($name);
    $describedBy = trim(($hint ? $id.'-hint ' : '').($hasError ? $id.'-error' : ''));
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

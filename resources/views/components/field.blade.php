@props(['name', 'label', 'type' => 'text', 'hint' => null, 'value' => null, 'required' => false])

@php($id = 'field-'.str_replace(['.', '[', ']'], '-', $name))

<div class="space-y-1">
    <label for="{{ $id }}" class="block font-medium">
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
            @if ($hint || $errors->has($name)) aria-describedby="{{ trim(($hint ? $id.'-hint ' : '').($errors->has($name) ? $id.'-error' : '')) }}" @endif
            @if ($errors->has($name)) aria-invalid="true" @endif
            {{ $attributes->class(['block w-full rounded-md border border-line bg-card px-3 py-2']) }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @required($required)
            @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->class(['block w-full rounded-md border border-line bg-card px-3 py-2']) }}>{{ $slot }}</select>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" @required($required)
            @if ($hint || $errors->has($name)) aria-describedby="{{ trim(($hint ? $id.'-hint ' : '').($errors->has($name) ? $id.'-error' : '')) }}" @endif
            @if ($errors->has($name)) aria-invalid="true" @endif
            {{ $attributes->class(['block w-full rounded-md border border-line bg-card px-3 py-2']) }}>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="text-sm font-medium text-danger">{{ $message }}</p>
    @enderror
</div>

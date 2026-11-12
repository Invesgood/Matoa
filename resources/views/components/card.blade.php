@props(['padding' => 'p-6'])

<section {{ $attributes->class(['rounded-2xl border border-line bg-card shadow-sm', $padding]) }}>
    {{ $slot }}
</section>

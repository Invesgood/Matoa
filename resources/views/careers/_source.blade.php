<div class="space-y-1 text-sm text-muted">
    <p class="flex items-start gap-1.5">
        <x-icon name="external" class="mt-0.5 size-4" />
        <span>Sumber: <a href="{{ $career->source_url }}" class="relative z-10 font-semibold text-brand underline underline-offset-2" target="_blank" rel="noopener">{{ $career->source_name }}<span class="sr-only"> (membuka tab baru)</span></a></span>
    </p>
    <p class="flex items-start gap-1.5">
        <x-icon name="calendar" class="mt-0.5 size-4" />
        <span>Diperbarui: <time datetime="{{ $career->source_updated_at->toDateString() }}">{{ $career->source_updated_at->translatedFormat('d F Y') }}</time></span>
    </p>
</div>

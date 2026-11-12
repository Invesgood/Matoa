<p class="text-sm text-muted">
    Sumber: <a href="{{ $career->source_url }}" class="underline" target="_blank" rel="noopener">{{ $career->source_name }}<span class="sr-only"> (membuka tab baru)</span></a>
    · Diperbarui: <time datetime="{{ $career->source_updated_at->toDateString() }}">{{ $career->source_updated_at->translatedFormat('d F Y') }}</time>
</p>

@props(['title', 'description' => null, 'readTarget' => '#main'])

<div class="mb-8 flex flex-wrap items-start justify-between gap-4">
    <div class="max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight">{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 text-lg text-muted">{{ $description }}</p>
        @endif
    </div>
    <div class="flex flex-wrap gap-2" data-no-read>
        <button type="button" data-read-target="{{ $readTarget }}" data-requires-speech class="rounded-md border border-line bg-card px-4 py-2 font-medium hover:border-brand">
            Dengarkan halaman ini
        </button>
        {{ $slot }}
    </div>
</div>

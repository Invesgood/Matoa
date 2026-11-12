@props(['title', 'description' => null, 'eyebrow' => null, 'readTarget' => '#main'])

<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div class="max-w-3xl">
        @if ($eyebrow)
            <p class="mb-1 text-sm font-bold tracking-wide text-accent uppercase">{{ $eyebrow }}</p>
        @endif
        <h1 class="text-3xl font-extrabold tracking-tight text-balance sm:text-4xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-3 text-lg text-pretty text-muted">{{ $description }}</p>
        @endif
    </div>
    <div class="flex flex-wrap items-center gap-2" data-no-read>
        <x-button type="button" variant="secondary" icon="volume" data-read-target="{{ $readTarget }}" data-requires-speech>
            Dengarkan
        </x-button>
        {{ $slot }}
    </div>
</div>

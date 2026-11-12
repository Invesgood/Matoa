{{-- One chat bubble. Also used (with $message = null) as the client-side template. --}}
@php
    $role = $message?->role ?? 'assistant';
    $isUser = $role === 'user';
@endphp

<article data-role="{{ $role }}" @class(['flex gap-3', 'flex-row-reverse' => $isUser])>
    <span data-message-avatar aria-hidden="true" @class([
        'grid size-9 shrink-0 place-items-center rounded-full text-sm font-bold',
        'bg-accent-soft text-accent' => $isUser,
        'bg-brand text-brand-ink' => ! $isUser,
    ])>
        @if ($isUser)
            {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
        @else
            <x-icon name="sparkles" class="size-4" />
        @endif
    </span>
    <div data-message-bubble @class([
        'max-w-[85%] rounded-2xl px-4 py-3 shadow-sm',
        'rounded-tr-md bg-brand text-brand-ink' => $isUser,
        'rounded-tl-md border border-line bg-card' => ! $isUser,
    ])>
        <h2 data-message-author class="sr-only">{{ $isUser ? 'Kamu' : 'Matoa' }}</h2>
        <div data-message-body class="prose-matoa">
            @if ($message && ! $isUser)
                {!! Str::markdown($message->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            @elseif ($message)
                {{ $message->content }}
            @endif
        </div>
        @unless ($isUser)
            <div data-message-actions class="mt-3 flex gap-1 border-t border-line pt-2" data-no-read>
                <button type="button" data-speak data-requires-speech class="inline-flex min-h-9 items-center gap-1.5 rounded-lg px-2.5 text-sm font-semibold text-brand hover:bg-brand-soft">
                    <x-icon name="volume" class="size-4" /> Dengarkan
                </button>
                <button type="button" data-stop data-requires-speech class="inline-flex min-h-9 items-center gap-1.5 rounded-lg px-2.5 text-sm font-semibold text-muted hover:bg-brand-soft">
                    <x-icon name="stop" class="size-4" /> Berhenti
                </button>
            </div>
        @endunless
    </div>
</article>

<x-layouts.app title="Konsultasi AI">
    <x-page-header title="Konsultasi karier dengan CARIS AI"
        description="Ketik atau ucapkan pertanyaanmu seputar jurusan dan karier. CARIS AI memberi gambaran dan alternatif, bukan keputusan. Untuk hal pribadi atau keputusan penting, hubungi guru BK."
        readTarget="#percakapan">
        @if ($messages->isNotEmpty())
            <form method="POST" action="{{ route('consultation.destroy') }}" onsubmit="return confirm('Hapus seluruh riwayat percakapan?')">
                @csrf
                @method('DELETE')
                <x-button variant="danger">Hapus riwayat</x-button>
            </form>
        @endif
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[3fr_1fr]">
        <div>
            <section id="percakapan" aria-label="Percakapan dengan CARIS AI" role="log" aria-live="polite" aria-relevant="additions"
                data-chat-log class="flex max-h-[60vh] min-h-64 flex-col gap-4 overflow-y-auto rounded-xl border border-line bg-page p-4" tabindex="0">
                @forelse ($messages as $message)
                    <article data-role="{{ $message->role }}" @class([
                        'max-w-[85%] rounded-xl px-4 py-3',
                        'ml-auto bg-brand text-brand-ink' => $message->role === 'user',
                        'bg-card border border-line' => $message->role === 'assistant',
                    ])>
                        <h2 class="mb-1 text-sm font-semibold">{{ $message->role === 'user' ? 'Kamu' : 'CARIS AI' }}</h2>
                        <div data-message-body class="prose-caris">
                            @if ($message->role === 'assistant')
                                {!! Str::markdown($message->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                            @else
                                {{ $message->content }}
                            @endif
                        </div>
                        @if ($message->role === 'assistant')
                            <div data-message-actions class="mt-2 flex gap-2 text-sm" data-no-read>
                                <button type="button" data-speak data-requires-speech class="rounded-md border border-line px-2 py-1 hover:border-brand">Dengarkan jawaban</button>
                                <button type="button" data-stop data-requires-speech class="rounded-md border border-line px-2 py-1 hover:border-brand">Berhenti</button>
                            </div>
                        @endif
                    </article>
                @empty
                    <p data-chat-empty class="m-auto max-w-md text-center text-muted">Belum ada percakapan. Coba salah satu contoh pertanyaan, atau tekan tombol Bicara untuk bertanya dengan suara.</p>
                @endforelse
            </section>

            <p data-chat-status role="status" class="mt-3 min-h-6 text-muted"></p>
            <p data-chat-error role="alert" class="mt-1 font-medium text-danger" hidden></p>

            <form method="POST" action="{{ route('consultation.store') }}" data-chat-form class="mt-3 rounded-xl border border-line bg-card p-4" data-no-read>
                @csrf
                <label for="chat-message" class="font-medium">Pertanyaanmu</label>
                <p id="chat-hint" class="text-sm text-muted">Tekan Enter untuk mengirim, Shift + Enter untuk baris baru.</p>
                <textarea id="chat-message" name="message" rows="3" maxlength="2000" aria-describedby="chat-hint"
                    class="mt-2 block w-full rounded-md border border-line bg-card px-3 py-2" placeholder="Contoh: Apa bedanya jurusan Psikologi dan Bimbingan Konseling?"></textarea>
                <div class="mt-3 flex flex-wrap gap-2">
                    <x-button data-chat-send>Kirim</x-button>
                    <x-button type="button" variant="secondary" data-chat-mic data-requires-listen aria-pressed="false">Bicara</x-button>
                </div>
            </form>
        </div>

        <aside aria-labelledby="contoh-heading" class="space-y-4" data-no-read>
            <x-card>
                <h2 id="contoh-heading" class="font-semibold">Contoh pertanyaan</h2>
                <ul class="mt-3 space-y-2">
                    @foreach ([
                        'Jurusan apa saja yang sesuai dengan hasil asesmen minatku?',
                        'Apa saja yang dipelajari di jurusan Teknik Informatika?',
                        'Aku suka menggambar tapi juga suka biologi, apa pilihan yang bisa kupertimbangkan?',
                        'Bagaimana cara mencari informasi jalur masuk kuliah yang resmi?',
                    ] as $suggestion)
                        <li><button type="button" data-chat-suggestion class="w-full rounded-md border border-line px-3 py-2 text-left hover:border-brand">{{ $suggestion }}</button></li>
                    @endforeach
                </ul>
            </x-card>
            <x-card>
                <h2 class="font-semibold">Butuh bicara langsung?</h2>
                <p class="mt-1 text-muted">Guru BK siap membantu, terutama untuk keputusan penting atau hal pribadi.</p>
                <x-button class="mt-3" variant="secondary" :href="route('referrals.create', ['sumber' => 'konsultasi', 'topik' => 'Tindak lanjut konsultasi AI'])">Ajukan rujukan ke guru BK</x-button>
            </x-card>
        </aside>
    </div>

    <template id="chat-message-template">
        <article class="max-w-[85%] rounded-xl px-4 py-3">
            <h2 class="mb-1 text-sm font-semibold" data-message-author></h2>
            <div data-message-body class="prose-caris"></div>
            <div data-message-actions class="mt-2 flex gap-2 text-sm" data-no-read>
                <button type="button" data-speak class="rounded-md border border-line px-2 py-1 hover:border-brand">Dengarkan jawaban</button>
                <button type="button" data-stop class="rounded-md border border-line px-2 py-1 hover:border-brand">Berhenti</button>
            </div>
        </article>
    </template>
</x-layouts.app>

@php
    $suggestions = [
        'Jurusan apa saja yang sesuai dengan hasil asesmen minatku?',
        'Apa saja yang dipelajari di jurusan Teknik Informatika?',
        'Aku suka menggambar tapi juga suka biologi, apa pilihan yang bisa kupertimbangkan?',
        'Bagaimana cara mencari informasi jalur masuk kuliah yang resmi?',
    ];
@endphp

<x-layouts.app title="Konsultasi AI">
    <p class="sr-only" data-voice-guide data-no-read>
        Halaman konsultasi AI. Kursor sudah berada di kotak pertanyaan.
        Ketikkan pertanyaanmu tentang jurusan atau karier, lalu tekan Enter. Jawaban Nexa akan dibacakan.
        Untuk bertanya dengan suara, tekan Alt Shift V lalu ucapkan tanya, diikuti pertanyaanmu.
        Tekan Ctrl kapan saja untuk mengulang panduan ini. Untuk kembali ke dasbor, tekan Tab sampai keluar dari kotak pertanyaan, lalu tekan 0.
    </p>

    <x-page-header eyebrow="Konsultasi AI" title="Ngobrol soal karier dengan Nexa"
        description="Ketik atau ucapkan pertanyaanmu. Nexa memberi gambaran dan alternatif, bukan keputusan. Untuk hal pribadi atau keputusan penting, hubungi guru BK."
        readTarget="#percakapan">
        @if ($messages->isNotEmpty())
            <form method="POST" action="{{ route('consultation.destroy') }}" onsubmit="return confirm('Hapus seluruh riwayat percakapan?')">
                @csrf
                @method('DELETE')
                <x-button variant="danger" icon="trash">Hapus riwayat</x-button>
            </form>
        @endif
    </x-page-header>

    <div class="grid gap-6 xl:grid-cols-[1fr_18rem]">
        <div class="flex min-h-[70vh] flex-col overflow-hidden rounded-3xl border border-line bg-card shadow-sm">
            <div class="flex items-center gap-3 border-b border-line px-5 py-4" data-no-read>
                <span class="grid size-11 place-items-center rounded-full bg-brand text-brand-ink" aria-hidden="true"><x-icon name="nexa-ai" class="size-7" /></span>
                <div>
                    <p class="font-bold">Nexa</p>
                    <p class="text-sm text-muted">Asisten informasi karier · jawaban bisa dibacakan</p>
                </div>
            </div>

            <section id="percakapan" aria-label="Percakapan dengan Nexa" role="log" aria-live="polite" aria-relevant="additions"
                data-chat-log tabindex="0" class="relative flex min-h-0 flex-1 flex-col gap-5 overflow-y-auto overscroll-contain bg-page/60 p-5 max-h-[55dvh] sm:max-h-[60vh]">
                @forelse ($messages as $message)
                    @include('consultation._message', ['message' => $message])
                @empty
                    <div data-chat-empty class="m-auto max-w-lg py-8 text-center">
                        <span class="mx-auto grid size-16 place-items-center rounded-2xl bg-brand-soft text-brand"><x-icon name="chat-dots" class="size-8" /></span>
                        <p class="mt-4 text-lg font-bold">Mulai percakapan pertamamu</p>
                        <p class="mt-1 text-muted">Pilih contoh pertanyaan di bawah, ketik sendiri, atau tekan tombol mikrofon untuk bertanya dengan suara.</p>
                        <ul class="mt-5 flex flex-col gap-2 text-left" data-no-read>
                            @foreach ($suggestions as $suggestion)
                                <li><button type="button" data-chat-suggestion class="w-full rounded-xl border border-line bg-card px-4 py-3 font-medium hover:border-brand hover:text-brand">{{ $suggestion }}</button></li>
                            @endforeach
                        </ul>
                    </div>
                @endforelse
            </section>

            <div data-chat-typing hidden class="flex items-center gap-3 border-t border-line px-5 py-3 text-muted" data-no-read>
                <span class="flex gap-1" aria-hidden="true">
                    <span class="typing-dot size-2 rounded-full bg-brand"></span>
                    <span class="typing-dot size-2 rounded-full bg-brand"></span>
                    <span class="typing-dot size-2 rounded-full bg-brand"></span>
                </span>
                Nexa sedang menyiapkan jawaban...
            </div>

            <form method="POST" action="{{ route('consultation.store') }}" data-chat-form data-user-initial="{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}" class="border-t border-line bg-card p-4" data-no-read>
                @csrf
                <p data-chat-error role="alert" class="mb-3 flex items-center gap-2 rounded-xl bg-danger-soft px-4 py-2 font-semibold text-danger" hidden></p>
                <label for="chat-message" class="sr-only">Pertanyaanmu</label>
                <div class="flex items-end gap-2 rounded-2xl border-2 border-line bg-card p-2 transition-colors focus-within:border-brand">
                    <textarea id="chat-message" name="message" data-voice-focus rows="2" maxlength="2000" aria-describedby="chat-hint"
                        class="max-h-48 min-h-12 flex-1 resize-none bg-transparent px-2 py-2 focus:outline-none" placeholder="Tulis pertanyaanmu di sini..."></textarea>
                    <button type="button" data-chat-mic data-requires-listen aria-pressed="false"
                        class="grid size-12 shrink-0 place-items-center rounded-xl bg-accent-soft text-accent transition-colors hover:bg-accent hover:text-white aria-pressed:bg-accent aria-pressed:text-white">
                        <x-icon name="mic" class="size-6" /><span class="sr-only">Bicara</span>
                    </button>
                    <button type="submit" data-chat-send class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand text-brand-ink transition-colors hover:bg-brand-strong disabled:opacity-60">
                        <x-icon name="send" class="size-5" /><span class="sr-only">Kirim</span>
                    </button>
                </div>
                {{-- The status ("Mendengarkan...", "Jawaban diterima.") takes the hint's place instead of
                     adding a new line, so the page does not grow or jump after each answer. --}}
                <div class="mt-2 grid text-sm text-muted">
                    <p id="chat-hint" data-chat-hint class="col-start-1 row-start-1">Enter untuk mengirim · Shift + Enter untuk baris baru · tombol mikrofon untuk bicara</p>
                    <p data-chat-status role="status" class="col-start-1 row-start-1 font-semibold text-brand"></p>
                </div>
            </form>
        </div>

        <aside aria-labelledby="bantuan-heading" class="space-y-5" data-no-read>
            @if ($messages->isNotEmpty())
                <x-card padding="p-5">
                    <h2 id="bantuan-heading" class="font-bold">Contoh pertanyaan</h2>
                    <ul class="mt-3 space-y-2">
                        @foreach ($suggestions as $suggestion)
                            <li><button type="button" data-chat-suggestion class="w-full rounded-xl border border-line px-3 py-2 text-left text-sm font-medium hover:border-brand hover:text-brand">{{ $suggestion }}</button></li>
                        @endforeach
                    </ul>
                </x-card>
            @else
                <h2 id="bantuan-heading" class="sr-only">Bantuan</h2>
            @endif
            <div class="rounded-2xl bg-brand-strong p-5 text-white">
                <x-icon name="users" class="size-7" />
                <p class="mt-3 font-bold">Butuh bicara langsung?</p>
                <p class="mt-1 text-sm text-white/85">Guru BK siap membantu, terutama untuk keputusan penting atau hal pribadi.</p>
                <a href="{{ route('referrals.create', ['sumber' => 'konsultasi', 'topik' => 'Tindak lanjut konsultasi AI']) }}"
                    class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 font-bold text-brand-strong hover:bg-brand-soft">Ajukan rujukan <x-icon name="arrow-right" class="size-4" /></a>
            </div>
            <div class="rounded-2xl border border-line bg-card p-5 text-sm pointer-coarse:hidden">
                <p class="flex items-center gap-2 font-bold"><x-icon name="keyboard" class="text-brand" /> Perintah suara</p>
                <p class="mt-2 text-muted">Tekan Alt+Shift+V lalu ucapkan "tanya ..." diikuti pertanyaanmu, atau "ulangi jawaban terakhir".</p>
            </div>
        </aside>
    </div>

    <template id="chat-message-template">
        @include('consultation._message', ['message' => null])
    </template>
</x-layouts.app>

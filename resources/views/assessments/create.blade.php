<x-layouts.app title="Mulai Asesmen">
    <p class="sr-only" data-voice-guide data-no-read>
        Halaman asesmen minat, berisi 30 pernyataan singkat. Tidak ada jawaban benar atau salah.
        Tekan Enter untuk mulai mengisi dengan suara. Matoa akan membacakan setiap pernyataan, lalu kamu menjawab dengan mengucapkan tidak, agak, atau sangat.
        Tekan Ctrl untuk mengulang panduan ini, atau 0 untuk kembali ke dasbor.
    </p>

    <x-page-header eyebrow="Asesmen" title="Seberapa sesuai pernyataan ini denganmu?"
        description="Baca setiap pernyataan, lalu pilih jawaban yang paling menggambarkan dirimu. Tidak ada jawaban benar atau salah." readTarget="#petunjuk" />

    <x-error-summary />

    <form method="POST" action="{{ route('assessments.store') }}" data-assessment-form>
        @csrf

        <div class="sticky top-0 z-20 -mx-4 mb-6 border-b border-line bg-page/95 px-4 py-3 backdrop-blur max-lg:top-[4.5rem] sm:-mx-6 sm:px-6 lg:-mx-10 lg:px-10" data-no-read>
            <div class="flex items-center justify-between gap-3 text-sm font-semibold">
                <span data-assessment-progress aria-live="polite">0 dari {{ count($questions) }} pernyataan terjawab</span>
                <span class="text-muted">{{ count($questions) }} pernyataan</span>
            </div>
            <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-brand-soft" aria-hidden="true">
                <div data-assessment-progress-bar class="h-full w-0 rounded-full bg-brand transition-[width] duration-300"></div>
            </div>
        </div>

        <section id="petunjuk" class="mb-6 rounded-2xl border border-accent/30 bg-accent-soft p-6" aria-labelledby="suara-heading">
            <div class="flex flex-wrap items-start gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-card text-accent"><x-icon name="mic" class="size-6" /></span>
                <div class="min-w-0 flex-1">
                    <h2 id="suara-heading" class="text-lg font-bold">Isi dengan suara</h2>
                    <p class="mt-1">
                        Matoa akan membacakan setiap pernyataan. Jawab dengan mengucapkan <strong>"tidak"</strong>, <strong>"agak"</strong>, atau <strong>"sangat"</strong>.
                        Ucapkan "lewati" untuk melompati, "ulangi" untuk mendengar lagi, atau "berhenti" untuk keluar.
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-3" data-no-read>
                        <x-button type="button" icon="mic" data-assessment-voice-start data-voice-focus>Mulai isi dengan suara</x-button>
                        <x-button type="button" variant="danger" icon="stop" data-assessment-voice-stop hidden>Hentikan mode suara</x-button>
                        <p data-assessment-voice-status role="status" class="font-semibold"></p>
                    </div>
                </div>
            </div>
        </section>

        <ol class="space-y-4">
            @foreach ($questions as $number => $question)
                <li>
                    <fieldset data-question="{{ $number }}" @error("answers.$number") aria-invalid="true" @enderror
                        class="rounded-2xl border bg-card p-5 shadow-sm transition-colors has-checked:border-brand/40 {{ $errors->has("answers.$number") ? 'border-danger' : 'border-line' }}">
                        <legend class="sr-only">Pernyataan {{ $number }}: {{ $question['text'] }}</legend>
                        <div class="flex gap-3" aria-hidden="true">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-brand-soft text-sm font-bold text-brand">{{ $number }}</span>
                            <p class="pt-0.5 text-lg font-semibold" data-statement>{{ $question['text'] }}</p>
                        </div>
                        <div class="mt-4 grid gap-2 sm:grid-cols-3">
                            @foreach ($options as $value => $label)
                                <label class="flex min-h-12 items-center gap-3 rounded-xl border-2 border-line px-4 py-2 font-medium transition-colors hover:border-brand/50 has-checked:border-brand has-checked:bg-brand-soft has-checked:text-brand has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                                    <input type="radio" name="answers[{{ $number }}]" value="{{ $value }}" class="size-5 accent-brand focus-visible:outline-none" required
                                        @checked((string) old("answers.$number") === (string) $value)>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @error("answers.$number")
                            <p class="mt-2 flex items-center gap-1.5 text-sm font-semibold text-danger"><x-icon name="alert" class="size-4" />{{ $message }}</p>
                        @enderror
                    </fieldset>
                </li>
            @endforeach
        </ol>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-line bg-card p-5">
            <p class="text-muted">Sudah menjawab semua? Lihat gambaran minatmu.</p>
            <x-button size="lg" icon="arrow-right">Lihat hasil asesmen</x-button>
        </div>
    </form>
</x-layouts.app>

<x-layouts.app title="Mulai Asesmen">
    <x-page-header title="Asesmen minat bakat"
        description="Baca setiap pernyataan, lalu pilih seberapa sesuai pernyataan itu dengan dirimu. Tidak ada jawaban benar atau salah." readTarget="#petunjuk" />

    <x-error-summary />

    <form method="POST" action="{{ route('assessments.store') }}" data-assessment-form class="space-y-6">
        @csrf

        <x-card id="petunjuk" aria-labelledby="suara-heading">
            <h2 id="suara-heading" class="text-lg font-semibold">Isi dengan suara</h2>
            <p class="mt-1 text-muted">
                CARIS AI akan membacakan setiap pernyataan. Jawab dengan mengucapkan <strong>"tidak"</strong>, <strong>"agak"</strong>, atau <strong>"sangat"</strong>.
                Ucapkan "lewati" untuk melompati, "ulangi" untuk mendengar lagi, atau "berhenti" untuk keluar.
            </p>
            <div class="mt-4 flex flex-wrap items-center gap-3" data-no-read>
                <x-button type="button" data-assessment-voice-start>Mulai isi dengan suara</x-button>
                <x-button type="button" variant="danger" data-assessment-voice-stop hidden>Hentikan mode suara</x-button>
                <p data-assessment-voice-status role="status" class="text-muted"></p>
            </div>
            <p class="mt-3 font-medium" data-assessment-progress aria-live="polite"></p>
        </x-card>

        <ol class="space-y-4">
            @foreach ($questions as $number => $question)
                <li>
                    <fieldset data-question="{{ $number }}" class="rounded-xl border border-line bg-card p-5" @error("answers.$number") aria-invalid="true" @enderror>
                        <legend class="sr-only">Pernyataan {{ $number }}: {{ $question['text'] }}</legend>
                        <p class="font-medium" aria-hidden="true"><span class="text-muted">{{ $number }}.</span> <span data-statement>{{ $question['text'] }}</span></p>
                        <div class="mt-3 grid gap-2 sm:grid-cols-3">
                            @foreach ($options as $value => $label)
                                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-line px-3 py-2 has-checked:border-brand has-checked:bg-brand-soft">
                                    <input type="radio" name="answers[{{ $number }}]" value="{{ $value }}" class="size-5 accent-brand" required
                                        @checked((string) old("answers.$number") === (string) $value)>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @error("answers.$number")
                            <p class="mt-2 text-sm font-medium text-danger">{{ $message }}</p>
                        @enderror
                    </fieldset>
                </li>
            @endforeach
        </ol>

        <x-button class="w-full sm:w-auto">Lihat hasil asesmen</x-button>
    </form>
</x-layouts.app>

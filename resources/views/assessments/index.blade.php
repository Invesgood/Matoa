<x-layouts.app title="Asesmen Minat Bakat">
    <p class="sr-only" data-voice-guide data-no-read>
        Halaman asesmen minat bakat.
        @if ($assessments->isEmpty())
            Kamu belum pernah mengikuti asesmen. Asesmen berisi 30 pernyataan singkat dan bisa dijawab dengan suara.
            Tekan Enter untuk mulai asesmen.
        @else
            Kamu sudah mengikuti asesmen {{ $assessments->count() }} kali. Hasil terakhirmu: {{ implode(', ', \App\Support\RiasecAssessment::labelsFor($assessments->first()->top_codes)) }}.
            Tekan Enter untuk mengulang asesmen, atau tekan 8 untuk membuka hasil terakhir.
        @endif
        Tekan Ctrl untuk mengulang panduan ini, atau 0 untuk kembali ke dasbor.
    </p>
    <x-page-header eyebrow="Asesmen" title="Asesmen minat bakat"
        description="Petakan kecenderungan minatmu dengan model RIASEC (Holland). Hasilnya bukan vonis, melainkan bahan refleksi dan diskusi dengan guru BK.">
        <x-button :href="route('assessments.create')" :icon="$assessments->isEmpty() ? 'arrow-right' : 'refresh'" data-voice-focus>{{ $assessments->isEmpty() ? 'Mulai asesmen' : 'Ulangi asesmen' }}</x-button>
    </x-page-header>

    <div class="mb-8 grid gap-4 sm:grid-cols-3">
        @foreach ([['clock', 'Sekitar 10 menit', '30 pernyataan singkat'], ['mic', 'Bisa dengan suara', 'Jawab "tidak", "agak", atau "sangat"'], ['heart', 'Tidak ada jawaban salah', 'Jawab sesuai dirimu']] as [$icon, $title, $text])
            <div class="flex items-center gap-3 rounded-2xl border border-line bg-card p-4">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-soft text-brand"><x-icon :name="$icon" /></span>
                <div><p class="font-bold">{{ $title }}</p><p class="text-sm text-muted">{{ $text }}</p></div>
            </div>
        @endforeach
    </div>

    @if ($assessments->isEmpty())
        <x-empty-state icon="clipboard-check" title="Belum ada asesmen">
            Kamu belum pernah mengikuti asesmen. Mulai sekarang untuk mengenal minatmu.
            <x-slot:action><x-button :href="route('assessments.create')" icon="arrow-right">Mulai asesmen</x-button></x-slot:action>
        </x-empty-state>
    @else
        <x-card aria-labelledby="riwayat-heading">
            <h2 id="riwayat-heading" class="text-xl font-bold">Riwayat asesmen</h2>
            <ul class="mt-4 divide-y divide-line">
                @foreach ($assessments as $assessment)
                    <li class="flex flex-wrap items-center gap-4 py-4">
                        <span class="grid h-12 min-w-16 place-items-center rounded-xl bg-accent-soft px-2 text-lg font-extrabold tracking-wider text-accent">{{ $assessment->top_codes }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold">{{ $assessment->created_at->translatedFormat('d F Y, H.i') }}</p>
                            <p class="text-sm text-muted">Kode minat: {{ $assessment->top_codes }}</p>
                        </div>
                        <x-badge :tone="$assessment->reflection ? 'success' : 'neutral'">{{ $assessment->reflection ? 'Sudah direfleksikan' : 'Belum direfleksikan' }}</x-badge>
                        <x-button :href="route('assessments.show', $assessment)" variant="secondary" size="sm" :data-voice-key="$loop->first ? '8' : null">Lihat hasil<span class="sr-only"> asesmen {{ $assessment->created_at->translatedFormat('d F Y') }}</span></x-button>
                    </li>
                @endforeach
            </ul>
        </x-card>
    @endif
</x-layouts.app>

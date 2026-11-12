<x-layouts.app title="Asesmen Minat Bakat">
    <x-page-header title="Asesmen minat bakat"
        description="Asesmen ini memetakan kecenderungan minatmu dengan model RIASEC (Holland). Hasilnya bukan vonis, melainkan bahan refleksi dan diskusi dengan guru BK.">
        <x-button :href="route('assessments.create')">{{ $assessments->isEmpty() ? 'Mulai asesmen' : 'Ulangi asesmen' }}</x-button>
    </x-page-header>

    <x-card aria-labelledby="riwayat-heading">
        <h2 id="riwayat-heading" class="text-xl font-semibold">Riwayat asesmen</h2>
        @if ($assessments->isEmpty())
            <p class="mt-3 text-muted">Kamu belum pernah mengikuti asesmen. Durasinya sekitar 10 menit dan bisa dijawab dengan suara.</p>
        @else
            <ul class="mt-3 divide-y divide-line">
                @foreach ($assessments as $assessment)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div>
                            <p class="font-medium">{{ $assessment->created_at->translatedFormat('d F Y, H.i') }}</p>
                            <p class="text-muted">Kode minat: {{ $assessment->top_codes }} · {{ $assessment->reflection ? 'Sudah direfleksikan' : 'Belum direfleksikan' }}</p>
                        </div>
                        <x-button :href="route('assessments.show', $assessment)" variant="secondary">Lihat hasil<span class="sr-only"> asesmen {{ $assessment->created_at->translatedFormat('d F Y') }}</span></x-button>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
</x-layouts.app>

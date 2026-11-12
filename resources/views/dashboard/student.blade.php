<x-layouts.app title="Dasbor">
    <x-page-header :title="'Halo, '.auth()->user()->name.'!'"
        description="Mulai eksplorasi kariermu. Ingat, CARIS AI membantu kamu berpikir, keputusan tetap milikmu bersama guru BK dan orang tua." />

    <div class="grid gap-6 lg:grid-cols-3">
        <x-card class="lg:col-span-2" aria-labelledby="langkah-heading">
            <h2 id="langkah-heading" class="text-xl font-semibold">Langkah eksplorasi</h2>
            <ol class="mt-4 space-y-4">
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold">1. Asesmen minat bakat</h3>
                        <p class="text-muted">
                            @if ($latestAssessment)
                                Hasil terakhir: {{ $latestAssessment->top_codes }} ({{ $latestAssessment->created_at->translatedFormat('d F Y') }}).
                            @else
                                Kenali kecenderungan minatmu lewat 30 pernyataan singkat.
                            @endif
                        </p>
                    </div>
                    <x-button :href="$latestAssessment ? route('assessments.show', $latestAssessment) : route('assessments.create')" variant="secondary">
                        {{ $latestAssessment ? 'Lihat hasil' : 'Mulai asesmen' }}
                    </x-button>
                </li>
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold">2. Jelajahi dan bandingkan jurusan</h3>
                        <p class="text-muted">Baca informasi jurusan beserta sumbernya, lalu bandingkan tanpa peringkat.</p>
                    </div>
                    <x-button :href="route('careers.index')" variant="secondary">Informasi karier</x-button>
                </li>
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold">3. Tanya CARIS AI</h3>
                        <p class="text-muted">Ketik atau ucapkan pertanyaanmu tentang jurusan dan karier.</p>
                    </div>
                    <x-button :href="route('consultation.index')" variant="secondary">Konsultasi AI</x-button>
                </li>
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold">4. Refleksi dan diskusi dengan guru BK</h3>
                        <p class="text-muted">Tuliskan refleksimu, lalu ajukan sesi bersama guru BK.</p>
                    </div>
                    <x-button :href="route('referrals.create')" variant="secondary">Ajukan rujukan</x-button>
                </li>
            </ol>
        </x-card>

        <x-card aria-labelledby="rujukan-heading">
            <h2 id="rujukan-heading" class="text-xl font-semibold">Rujukan terbaru</h2>
            @forelse ($referrals as $referral)
                <div class="mt-4 border-t border-line pt-3 first-of-type:border-0 first-of-type:pt-0">
                    <p class="font-medium">{{ $referral->topic }}</p>
                    <p class="text-sm text-muted">Status: {{ $referral->statusLabel() }}</p>
                </div>
            @empty
                <p class="mt-3 text-muted">Belum ada permintaan rujukan.</p>
            @endforelse
            <a href="{{ route('referrals.index') }}" class="mt-4 inline-block font-medium text-brand underline">Lihat semua rujukan</a>
        </x-card>
    </div>
</x-layouts.app>

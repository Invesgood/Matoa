<x-layouts.app title="Hasil Asesmen">
    <x-page-header title="Hasil asesmen minatmu"
        :description="'Diisi pada '.$assessment->created_at->translatedFormat('d F Y, H.i').'. Hasil ini menggambarkan kecenderungan minat, bukan kemampuan, dan bukan penentu jurusan.'" />

    <div class="grid gap-6 lg:grid-cols-[3fr_2fr]">
        <x-card id="ringkasan" aria-labelledby="kode-heading">
            <h2 id="kode-heading" class="text-xl font-semibold">Tiga minat terkuatmu: {{ $assessment->top_codes }}</h2>
            <ol class="mt-4 space-y-4">
                @foreach (str_split($assessment->top_codes) as $code)
                    <li>
                        <h3 class="font-semibold">{{ $loop->iteration }}. {{ $types[$code]['label'] }}</h3>
                        <p class="text-muted">{{ $types[$code]['description'] }}</p>
                    </li>
                @endforeach
            </ol>

            <h3 class="mt-8 font-semibold">Skor setiap tipe minat</h3>
            <table class="mt-3 w-full text-left">
                <caption class="sr-only">Skor minat per tipe, nilai maksimal {{ $maxScore }}</caption>
                <thead class="text-sm text-muted">
                    <tr><th scope="col" class="py-1">Tipe minat</th><th scope="col" class="py-1">Skor (maks. {{ $maxScore }})</th></tr>
                </thead>
                <tbody>
                    @foreach ($types as $code => $type)
                        <tr class="border-t border-line">
                            <th scope="row" class="py-2 pr-3 font-medium">{{ $type['label'] }}</th>
                            <td class="w-1/2 py-2">
                                <div class="flex items-center gap-3">
                                    <div class="h-3 flex-1 rounded-full bg-brand-soft" aria-hidden="true">
                                        <div class="h-3 rounded-full bg-brand" style="width: {{ round(($assessment->scores[$code] ?? 0) / $maxScore * 100) }}%"></div>
                                    </div>
                                    <span>{{ $assessment->scores[$code] ?? 0 }}</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>

        <div class="space-y-6">
            <x-card id="refleksi" aria-labelledby="refleksi-heading">
                <h2 id="refleksi-heading" class="text-xl font-semibold">Refleksi</h2>
                <p class="mt-1 text-muted">Apakah hasil ini sesuai dengan yang kamu rasakan? Kegiatan apa yang membuatmu bersemangat? Apa yang masih membuatmu ragu?</p>
                <x-error-summary />
                <form method="POST" action="{{ route('assessments.reflect', $assessment) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <x-field type="textarea" name="reflection" label="Tulis refleksimu" :value="$assessment->reflection" rows="5" required />
                    <x-button>Simpan refleksi</x-button>
                </form>
            </x-card>

            <x-card aria-labelledby="lanjut-heading">
                <h2 id="lanjut-heading" class="text-xl font-semibold">Langkah berikutnya</h2>
                <div class="mt-3 flex flex-col gap-2">
                    <x-button :href="route('consultation.index')" variant="secondary">Diskusikan dengan CARIS AI</x-button>
                    <x-button :href="route('referrals.create', ['sumber' => 'asesmen', 'topik' => 'Membahas hasil asesmen minat '.$assessment->top_codes])" variant="secondary">Bahas bersama guru BK</x-button>
                </div>
            </x-card>
        </div>
    </div>

    <section aria-labelledby="jurusan-heading" class="mt-10">
        <h2 id="jurusan-heading" class="text-2xl font-semibold">Jurusan yang bisa kamu jelajahi</h2>
        <p class="mt-1 text-muted">Jurusan berikut memiliki kesamaan dengan dua minat terkuatmu. Daftar disusun menurut abjad, bukan peringkat.</p>
        @if ($relatedCareers->isEmpty())
            <p class="mt-4 text-muted">Belum ada informasi jurusan yang cocok di katalog. Jelajahi semua jurusan di menu Informasi Karier.</p>
        @else
            <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($relatedCareers as $career)
                    <li class="rounded-xl border border-line bg-card p-5">
                        <h3 class="font-semibold"><a href="{{ route('careers.show', $career) }}" class="underline-offset-4 hover:underline">{{ $career->name }}</a></h3>
                        <p class="text-sm text-muted">{{ $career->field }} · minat yang sama: {{ implode(', ', $career->sharedCodesWith($assessment->top_codes)) }}</p>
                        <p class="mt-2">{{ $career->summary }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layouts.app>

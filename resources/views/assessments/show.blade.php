<x-layouts.app title="Hasil Asesmen">
    <p class="sr-only" data-voice-guide data-no-read>
        Hasil asesmen minatmu. Tiga minat terkuatmu adalah {{ implode(', ', \App\Support\RiasecAssessment::labelsFor($assessment->top_codes)) }}.
        @if ($relatedCareers->isNotEmpty())
            Jurusan yang paling sejalan dengan minatmu: {{ $relatedCareers->take(3)->pluck('name')->join(', ', ', dan ') }}.
        @endif
        Hasil ini menggambarkan kecenderungan minat, bukan penentu jurusan.
        Tekan Alt Shift B untuk membacakan hasil lengkap. Tekan 2 untuk mendiskusikannya dengan AI, tekan 5 untuk mengajukan rujukan ke guru BK, atau tekan 0 untuk kembali ke dasbor. Tekan Ctrl untuk mengulang panduan ini.
    </p>

    <x-page-header eyebrow="Hasil asesmen" title="Ini gambaran minatmu"
        :description="'Diisi pada '.$assessment->created_at->translatedFormat('d F Y, H.i').'. Hasil ini menggambarkan kecenderungan minat, bukan kemampuan, dan bukan penentu jurusan.'" />

    <div class="grid gap-6 xl:grid-cols-[3fr_2fr]">
        <div class="space-y-6">
            <x-card id="ringkasan" aria-labelledby="kode-heading">
                <h2 id="kode-heading" class="text-xl font-bold">Tiga minat terkuatmu: {{ $assessment->top_codes }}</h2>
                <ol class="mt-5 grid gap-3 sm:grid-cols-3">
                    @foreach (str_split($assessment->top_codes) as $code)
                        <li class="rounded-2xl border border-line bg-page p-4">
                            <span class="grid size-11 place-items-center rounded-xl bg-accent-soft text-xl font-extrabold text-ink high-contrast:text-black" aria-hidden="true">{{ $code }}</span>
                            <h3 class="mt-3 font-bold"><span class="sr-only">Peringkat minat {{ $loop->iteration }}: </span>{{ $types[$code]['label'] }}</h3>
                            <p class="mt-1 text-sm text-muted">{{ $types[$code]['description'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </x-card>

            <x-card aria-labelledby="skor-heading">
                <h2 id="skor-heading" class="text-xl font-bold">Skor setiap tipe minat</h2>
                <table class="mt-4 w-full text-left">
                    <caption class="sr-only">Skor minat per tipe, nilai maksimal {{ $maxScore }}</caption>
                    <thead class="sr-only">
                        <tr><th scope="col">Tipe minat</th><th scope="col">Skor (maks. {{ $maxScore }})</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($types as $code => $type)
                            @php($score = $assessment->scores[$code] ?? 0)
                            <tr>
                                <th scope="row" class="py-2 pr-4 align-middle font-semibold sm:w-2/5">{{ $type['label'] }}</th>
                                <td class="py-2 align-middle">
                                    <div class="flex items-center gap-3">
                                        <div class="h-3 flex-1 overflow-hidden rounded-full bg-brand-soft" aria-hidden="true">
                                            <div @class(['h-full rounded-full', 'bg-accent' => str_contains($assessment->top_codes, $code), 'bg-brand' => ! str_contains($assessment->top_codes, $code)])
                                                style="width: {{ round($score / $maxScore * 100) }}%"></div>
                                        </div>
                                        <span class="w-12 text-right font-bold">{{ $score }}<span class="font-normal text-muted">/{{ $maxScore }}</span></span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card id="refleksi" aria-labelledby="refleksi-heading">
                <h2 id="refleksi-heading" class="text-xl font-bold">Refleksi</h2>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-muted">
                    <li>Apakah hasil ini sesuai dengan yang kamu rasakan?</li>
                    <li>Kegiatan apa yang membuatmu bersemangat?</li>
                    <li>Apa yang masih membuatmu ragu?</li>
                </ul>
                <div class="mt-4"><x-error-summary /></div>
                <form method="POST" action="{{ route('assessments.reflect', $assessment) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <x-field type="textarea" name="reflection" label="Tulis refleksimu" :value="$assessment->reflection" rows="5" required />
                    <x-button icon="check">Simpan refleksi</x-button>
                </form>
            </x-card>

            <x-card aria-labelledby="lanjut-heading">
                <h2 id="lanjut-heading" class="text-xl font-bold">Langkah berikutnya</h2>
                <div class="mt-4 flex flex-col gap-2">
                    <x-button :href="route('consultation.index')" variant="soft" icon="message">Diskusikan dengan Nexa</x-button>
                    <x-button :href="route('referrals.create', ['sumber' => 'asesmen', 'topik' => 'Membahas hasil asesmen minat '.$assessment->top_codes])" variant="secondary" icon="users">Bahas bersama guru BK</x-button>
                </div>
            </x-card>
        </div>
    </div>

    <section aria-labelledby="jurusan-heading" class="mt-12">
        <h2 id="jurusan-heading" class="text-2xl font-extrabold tracking-tight">Jurusan yang bisa kamu jelajahi</h2>
        <p class="mt-1 text-muted">Jurusan berikut memiliki kesamaan dengan dua minat terkuatmu, diurutkan dari yang paling sejalan dengan skor minatmu. Urutan ini hanya titik awal eksplorasi, bukan peringkat mutlak: kemampuan, nilai, dan cita-citamu juga penting.</p>
        @if ($relatedCareers->isEmpty())
            <x-empty-state icon="book" title="Belum ada yang cocok di katalog" class="mt-5">Jelajahi semua jurusan di menu Informasi Karier.</x-empty-state>
        @else
            <ul class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($relatedCareers as $career)
                    <li>
                        <x-feature-card icon="graduation" :title="$career->name" :href="route('careers.show', $career)" class="h-full">
                            <p class="text-sm">{{ $career->field }} · minat yang sama: <strong class="text-accent">{{ implode(', ', $career->sharedCodesWith($assessment->top_codes)) }}</strong></p>
                            <p class="mt-2">{{ $career->summary }}</p>
                        </x-feature-card>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layouts.app>

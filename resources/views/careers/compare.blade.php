<x-layouts.app title="Bandingkan Jurusan">
    <x-page-header eyebrow="Perbandingan" title="Bandingkan alternatif jurusan"
        description="Pilih 2 sampai 3 jurusan untuk dilihat berdampingan. Tidak ada peringkat atau skor: setiap jurusan punya kelebihan dan tantangan, dan yang paling sesuai bergantung pada dirimu." readTarget="#hasil-perbandingan" />

    <x-error-summary />

    <form method="GET" action="{{ route('careers.compare') }}" class="mb-10 rounded-2xl border border-line bg-card p-5 shadow-sm sm:p-6">
        <fieldset>
            <legend class="text-lg font-bold">Pilih jurusan <span class="font-normal text-muted">(maksimal 3)</span></legend>
            <div class="mt-4 grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($careers as $career)
                    <label class="flex min-h-12 items-center gap-3 rounded-xl border-2 border-line px-4 py-2 transition-colors hover:border-brand/50 has-checked:border-brand has-checked:bg-brand-soft has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                        <input type="checkbox" name="karier[]" value="{{ $career->id }}" class="size-5 accent-brand focus-visible:outline-none" @checked(in_array($career->id, $selectedIds, true))>
                        <span class="font-semibold">{{ $career->name }} <span class="block text-sm font-normal text-muted">{{ $career->field }}</span></span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <x-button class="mt-5" icon="columns">Bandingkan</x-button>
    </form>

    <section id="hasil-perbandingan" aria-labelledby="hasil-heading">
        <h2 id="hasil-heading" class="text-2xl font-extrabold tracking-tight">Hasil perbandingan</h2>
        @if ($selected->count() < 2)
            <x-empty-state icon="columns" title="Pilih minimal 2 jurusan" class="mt-4">Centang dua atau tiga jurusan di atas, lalu tekan Bandingkan.</x-empty-state>
        @else
            <p class="mt-1 text-muted">Urutan kolom mengikuti urutan pilihanmu, bukan peringkat.</p>
            <div class="mt-5 overflow-x-auto rounded-2xl border border-line bg-card shadow-sm">
                <table class="w-full min-w-[720px] text-left">
                    <caption class="sr-only">Perbandingan {{ $selected->pluck('name')->join(', ', ' dan ') }}</caption>
                    <thead>
                        <tr class="border-b border-line bg-brand-soft">
                            <th scope="col" class="w-48 p-4 text-sm font-bold text-muted uppercase">Aspek</th>
                            @foreach ($selected as $career)
                                <th scope="col" class="p-4 text-lg font-extrabold">{{ $career->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line align-top">
                        @foreach ([
                            'field' => 'Rumpun',
                            'summary' => 'Gambaran',
                            'study_topics' => 'Yang dipelajari',
                            'supporting_subjects' => 'Mata pelajaran pendukung',
                            'career_prospects' => 'Prospek karier',
                            'skills_needed' => 'Keterampilan yang dibutuhkan',
                        ] as $attribute => $label)
                            <tr>
                                <th scope="row" class="p-4 font-bold">{{ $label }}</th>
                                @foreach ($selected as $career)
                                    <td class="p-4">{{ $career->{$attribute} }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr>
                            <th scope="row" class="p-4 font-bold">Keterkaitan dengan minatmu</th>
                            @foreach ($selected as $career)
                                <td class="p-4">
                                    @if (! $studentCodes)
                                        <span class="text-muted">Ikuti asesmen minat untuk melihat keterkaitannya.</span>
                                    @elseif ($career->sharedCodesWith($studentCodes))
                                        <x-badge tone="accent">Minat sama: {{ implode(', ', $career->sharedCodesWith($studentCodes)) }}</x-badge>
                                    @else
                                        Tidak ada kode minat yang sama, tetapi tetap bisa dipertimbangkan.
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th scope="row" class="p-4 font-bold">Sumber dan tanggal pembaruan</th>
                            @foreach ($selected as $career)
                                <td class="p-4">@include('careers._source')</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>

            <x-card class="mt-6" aria-labelledby="refleksi-heading">
                <h3 id="refleksi-heading" class="text-lg font-bold">Refleksikan perbandinganmu</h3>
                <ul class="mt-3 space-y-2">
                    @foreach (['Kegiatan belajar mana yang paling ingin kamu jalani setiap hari?', 'Keterampilan mana yang sudah kamu miliki, dan mana yang ingin kamu kembangkan?', 'Informasi apa yang masih perlu kamu cari dari sumber resmi atau dari kakak kelas?'] as $question)
                        <li class="flex gap-2"><x-icon name="arrow-right" class="mt-1 size-4 text-brand" />{{ $question }}</li>
                    @endforeach
                </ul>
                @if (auth()->user()->isStudent())
                    <x-button class="mt-5" variant="soft" icon="users" :href="route('referrals.create', ['sumber' => 'perbandingan', 'topik' => 'Diskusi pilihan jurusan: '.$selected->pluck('name')->join(', ')])">
                        Diskusikan pilihan ini dengan guru BK
                    </x-button>
                @endif
            </x-card>
        @endif
    </section>
</x-layouts.app>

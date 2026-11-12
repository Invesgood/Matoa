<x-layouts.app title="Bandingkan Jurusan">
    <x-page-header title="Bandingkan alternatif jurusan"
        description="Pilih 2 sampai 3 jurusan untuk dilihat berdampingan. Tidak ada peringkat atau skor: setiap jurusan punya kelebihan dan tantangan, dan yang paling sesuai bergantung pada dirimu." readTarget="#hasil-perbandingan" />

    <x-error-summary />

    <form method="GET" action="{{ route('careers.compare') }}" class="mb-8 rounded-xl border border-line bg-card p-5">
        <fieldset>
            <legend class="font-semibold">Pilih jurusan (maksimal 3)</legend>
            <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($careers as $career)
                    <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-line px-3 py-2 has-checked:border-brand has-checked:bg-brand-soft">
                        <input type="checkbox" name="karier[]" value="{{ $career->id }}" class="size-5 accent-brand" @checked(in_array($career->id, $selectedIds, true))>
                        <span>{{ $career->name }} <span class="text-sm text-muted">({{ $career->field }})</span></span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <x-button class="mt-4">Bandingkan</x-button>
    </form>

    <section id="hasil-perbandingan" aria-labelledby="hasil-heading">
        <h2 id="hasil-heading" class="text-2xl font-semibold">Hasil perbandingan</h2>
        @if ($selected->count() < 2)
            <p class="mt-3 text-muted">Pilih minimal 2 jurusan untuk melihat perbandingan.</p>
        @else
            <p class="mt-2 text-muted">Urutan kolom mengikuti urutan pilihanmu, bukan peringkat.</p>
            <div class="mt-4 overflow-x-auto rounded-xl border border-line bg-card">
                <table class="w-full min-w-[640px] text-left">
                    <caption class="sr-only">Perbandingan {{ $selected->pluck('name')->join(', ', ' dan ') }}</caption>
                    <thead>
                        <tr class="border-b border-line">
                            <th scope="col" class="p-4 text-muted">Aspek</th>
                            @foreach ($selected as $career)
                                <th scope="col" class="p-4 text-lg">{{ $career->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="align-top">
                        @foreach ([
                            'field' => 'Rumpun',
                            'summary' => 'Gambaran',
                            'study_topics' => 'Yang dipelajari',
                            'supporting_subjects' => 'Mata pelajaran pendukung',
                            'career_prospects' => 'Prospek karier',
                            'skills_needed' => 'Keterampilan yang dibutuhkan',
                        ] as $attribute => $label)
                            <tr class="border-b border-line">
                                <th scope="row" class="p-4 font-semibold">{{ $label }}</th>
                                @foreach ($selected as $career)
                                    <td class="p-4">{{ $career->{$attribute} }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="border-b border-line">
                            <th scope="row" class="p-4 font-semibold">Keterkaitan dengan minatmu</th>
                            @foreach ($selected as $career)
                                <td class="p-4">
                                    @if (! $studentCodes)
                                        Ikuti asesmen minat untuk melihat keterkaitannya.
                                    @elseif ($career->sharedCodesWith($studentCodes))
                                        Ada minat yang sama: {{ implode(', ', $career->sharedCodesWith($studentCodes)) }}.
                                    @else
                                        Tidak ada kode minat yang sama, tetapi tetap bisa dipertimbangkan.
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th scope="row" class="p-4 font-semibold">Sumber dan tanggal pembaruan</th>
                            @foreach ($selected as $career)
                                <td class="p-4">@include('careers._source')</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>

            <x-card class="mt-6" aria-labelledby="refleksi-heading">
                <h3 id="refleksi-heading" class="text-lg font-semibold">Refleksikan perbandinganmu</h3>
                <ul class="mt-3 list-disc space-y-2 pl-5">
                    <li>Kegiatan belajar mana yang paling ingin kamu jalani setiap hari?</li>
                    <li>Keterampilan mana yang sudah kamu miliki, dan mana yang ingin kamu kembangkan?</li>
                    <li>Informasi apa yang masih perlu kamu cari dari sumber resmi atau dari kakak kelas?</li>
                </ul>
                @if (auth()->user()->isStudent())
                    <x-button class="mt-4" variant="secondary" :href="route('referrals.create', ['sumber' => 'perbandingan', 'topik' => 'Diskusi pilihan jurusan: '.$selected->pluck('name')->join(', ')])">
                        Diskusikan pilihan ini dengan guru BK
                    </x-button>
                @endif
            </x-card>
        @endif
    </section>
</x-layouts.app>

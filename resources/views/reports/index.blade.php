@php
    $periodLabel = $from->translatedFormat('d F Y').' – '.$until->translatedFormat('d F Y');
    $query = ['dari' => $from->toDateString(), 'sampai' => $until->toDateString()];
@endphp

<x-layouts.app title="Laporan Rujukan">
    <div class="no-print">
        <x-page-header eyebrow="Laporan" title="Rekap rujukan"
            :description="'Ringkasan rujukan siswa yang memilih Anda, periode '.$periodLabel.'.'" readTarget="#laporan">
            <x-button type="button" variant="secondary" icon="printer" onclick="window.print()">Cetak / PDF</x-button>
            <x-button :href="route('reports.download', $query)" icon="download">Unduh Excel (CSV)</x-button>
        </x-page-header>

        <x-error-summary />

        <form method="GET" action="{{ route('reports.index') }}" class="mb-8 rounded-2xl border border-line bg-card p-5 shadow-sm">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-bold text-muted">Periode cepat:</span>
                @foreach ($presets as $label => [$presetFrom, $presetUntil])
                    @php($isActive = $presetFrom->isSameDay($from) && $presetUntil->isSameDay($until))
                    <a href="{{ route('reports.index', ['dari' => $presetFrom->toDateString(), 'sampai' => $presetUntil->toDateString()]) }}" @if ($isActive) aria-current="true" @endif
                        @class(['inline-flex min-h-10 items-center rounded-full border px-4 text-sm font-bold transition-colors', 'border-brand bg-brand text-brand-ink' => $isActive, 'border-line bg-card text-muted hover:border-brand hover:text-brand' => ! $isActive])>{{ $label }}</a>
                @endforeach
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                <x-field type="date" name="dari" label="Dari tanggal" :value="$from->toDateString()" />
                <x-field type="date" name="sampai" label="Sampai tanggal" :value="$until->toDateString()" />
                <x-button icon="search">Tampilkan</x-button>
            </div>
        </form>
    </div>

    <div id="laporan">
        {{-- Letterhead, only on paper/PDF. --}}
        <div class="mb-6 hidden border-b-2 border-ink pb-4 text-center print:block">
            <p class="text-xl font-extrabold uppercase">Laporan Rekap Rujukan Layanan Bimbingan dan Konseling</p>
            <p class="mt-1">Bidang Karier · Matoa</p>
            <p class="mt-3 text-left">Guru BK: <strong>{{ auth()->user()->name }}</strong></p>
            <p class="text-left">Periode: <strong>{{ $periodLabel }}</strong></p>
        </div>

        <section aria-labelledby="ringkasan-heading">
            <h2 id="ringkasan-heading" class="sr-only">Ringkasan</h2>
            <dl class="grid grid-cols-2 gap-4 lg:grid-cols-5 print:grid-cols-5">
                @foreach ([
                    ['Rujukan masuk', $referrals->count(), 'users'],
                    ['Siswa', $studentCount, 'user'],
                    ['Menunggu', $statusCounts['menunggu'], 'clock'],
                    ['Dijadwalkan', $statusCounts['dijadwalkan'], 'calendar'],
                    ['Selesai', $statusCounts['selesai'], 'check'],
                ] as [$label, $value, $icon])
                    <div class="rounded-2xl border border-line bg-card p-5 shadow-sm print:p-3 print:shadow-none">
                        <dt class="flex items-center gap-2 text-sm font-bold text-muted"><x-icon :name="$icon" class="size-4 print:hidden" /> {{ $label }}</dt>
                        <dd class="mt-2 text-4xl font-extrabold print:text-2xl">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section aria-labelledby="asal-heading" class="mt-6 rounded-2xl border border-line bg-card p-5 shadow-sm print:shadow-none">
            <h2 id="asal-heading" class="font-bold">Asal rujukan</h2>
            <ul class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-4 print:grid-cols-4">
                @foreach ($sourceCounts as $source => $count)
                    <li class="flex items-center justify-between gap-3 rounded-xl bg-page px-4 py-2">
                        <span>{{ \App\Models\Referral::SOURCES[$source] }}</span>
                        <strong>{{ $count }}</strong>
                    </li>
                @endforeach
            </ul>
        </section>

        <section aria-labelledby="daftar-heading" class="mt-6">
            <h2 id="daftar-heading" class="text-xl font-bold">Daftar rujukan</h2>
            @if ($referrals->isEmpty())
                <x-empty-state icon="chart" title="Tidak ada rujukan pada periode ini" class="mt-4">Pilih periode lain untuk melihat rekap.</x-empty-state>
            @else
                <div class="mt-4 overflow-x-auto rounded-2xl border border-line bg-card shadow-sm print:overflow-visible print:rounded-none print:shadow-none">
                    <table class="w-full min-w-[900px] text-left text-sm print:min-w-0 print:text-xs">
                        <caption class="sr-only">Daftar rujukan periode {{ $periodLabel }}</caption>
                        <thead class="bg-brand-soft">
                            <tr>
                                @foreach (['No', 'Tanggal', 'Siswa', 'Topik', 'Asal', 'Status', 'Jadwal', 'Catatan guru BK'] as $heading)
                                    <th scope="col" class="p-3 font-bold">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line align-top">
                            @foreach ($referrals as $referral)
                                <tr>
                                    <td class="p-3">{{ $loop->iteration }}</td>
                                    <td class="p-3 whitespace-nowrap">{{ $referral->created_at->translatedFormat('d M Y') }}</td>
                                    <th scope="row" class="p-3 font-semibold">{{ $referral->student->name }}@if ($referral->student->class_name)<span class="block font-normal text-muted">{{ $referral->student->class_name }}</span>@endif</th>
                                    <td class="p-3">{{ $referral->topic }}</td>
                                    <td class="p-3">{{ $referral->sourceLabel() }}</td>
                                    <td class="p-3 whitespace-nowrap">{{ $referral->statusLabel() }}</td>
                                    <td class="p-3 whitespace-nowrap">{{ $referral->scheduled_at?->translatedFormat('d M Y, \\p\\u\\k\\u\\l H.i') ?? '–' }}</td>
                                    <td class="p-3 whitespace-pre-line">{{ $referral->counselor_note ?? '–' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Signature block, only on paper/PDF. --}}
        <div class="mt-12 hidden grid-cols-2 gap-8 text-center print:grid">
            <div>
                <p>Mengetahui,</p>
                <p>Kepala Sekolah</p>
                <p class="mt-20">(.................................................)</p>
            </div>
            <div>
                <p>........................, {{ now()->translatedFormat('d F Y') }}</p>
                <p>Guru BK</p>
                <p class="mt-20 font-bold">{{ auth()->user()->name }}</p>
            </div>
        </div>
    </div>
</x-layouts.app>

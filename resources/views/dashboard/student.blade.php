@php
    $steps = [
        ['icon' => 'clipboard-check', 'title' => 'Asesmen minat bakat', 'done' => (bool) $latestAssessment,
            'text' => $latestAssessment ? 'Kode minatmu: '.$latestAssessment->top_codes.'. Diisi '.$latestAssessment->created_at->translatedFormat('d F Y').'.' : 'Kenali kecenderungan minatmu lewat 30 pernyataan singkat, sekitar 10 menit.',
            'href' => $latestAssessment ? route('assessments.show', $latestAssessment) : route('assessments.create'),
            'cta' => $latestAssessment ? 'Lihat hasil' : 'Mulai asesmen'],
        ['icon' => 'book', 'title' => 'Jelajahi dan bandingkan jurusan', 'done' => false,
            'text' => 'Baca informasi jurusan beserta sumbernya, lalu bandingkan tanpa peringkat.',
            'href' => route('careers.index'), 'cta' => 'Informasi karier'],
        ['icon' => 'message', 'title' => 'Tanya Matoa', 'done' => false,
            'text' => 'Ketik atau ucapkan pertanyaanmu tentang jurusan dan karier.',
            'href' => route('consultation.index'), 'cta' => 'Mulai konsultasi'],
        ['icon' => 'users', 'title' => 'Refleksi dan diskusi dengan guru BK', 'done' => (bool) $latestAssessment?->reflection,
            'text' => 'Tuliskan refleksimu, lalu ajukan sesi bersama guru BK.',
            'href' => route('referrals.create'), 'cta' => 'Ajukan rujukan'],
    ];
@endphp

<x-layouts.app title="Dasbor">
    <p class="sr-only" data-voice-guide data-no-read>
        Kamu berada di dasbor Matoa, {{ auth()->user()->name }}.
        @if ($latestAssessment)
            Hasil asesmen minat terakhirmu: {{ implode(', ', \App\Support\RiasecAssessment::labelsFor($latestAssessment->top_codes)) }}.
        @else
            Kamu belum mengikuti asesmen minat. Disarankan mulai dari asesmen dengan menekan 1.
        @endif
        @if ($nextMeeting)
            Jadwal bimbingan terdekat: {{ $nextMeeting->scheduled_at->translatedFormat('l, d F Y, \\p\\u\\k\\u\\l H.i') }}, bertemu {{ $nextMeeting->counselor?->name ?? 'guru BK' }}.
        @endif
        Pilih menu dengan menekan angka.
        Tekan 1 untuk asesmen minat bakat.
        Tekan 2 untuk konsultasi dengan AI.
        Tekan 3 untuk informasi karier.
        Tekan 4 untuk jadwal bimbingan.
        Tekan 5 untuk rujukan ke guru BK.
        Tekan 6 untuk membandingkan jurusan.
        Tekan Ctrl kapan saja untuk mengulang panduan ini.
        Di halaman mana pun, tekan 0 untuk kembali ke dasbor, dan tekan Ctrl untuk mendengarkan panduan halaman yang baru terbuka atau mengulangnya.
    </p>

    <x-page-header eyebrow="Dasbor siswa" :title="'Halo, '.auth()->user()->name.'!'"
        description="Mau mulai dari mana hari ini? Ingat, Matoa membantu kamu berpikir. Keputusan tetap milikmu bersama guru BK dan orang tua." />

    <div class="grid gap-6 xl:grid-cols-[2fr_1fr]">
        <x-card aria-labelledby="langkah-heading">
            <h2 id="langkah-heading" class="text-xl font-bold">Langkah eksplorasi</h2>
            <ol class="mt-6 space-y-3">
                @foreach ($steps as $step)
                    <li class="flex flex-wrap items-center gap-4 rounded-2xl border border-line p-4 sm:flex-nowrap">
                        <span @class([
                            'grid size-12 shrink-0 place-items-center rounded-xl',
                            'bg-success-soft text-success' => $step['done'],
                            'bg-brand-soft text-brand' => ! $step['done'],
                        ])>
                            <x-icon :name="$step['done'] ? 'check' : $step['icon']" class="size-6" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold">
                                <span class="text-muted">{{ $loop->iteration }}.</span> {{ $step['title'] }}
                                @if ($step['done'])
                                    <x-badge tone="success" class="ml-1 align-middle">Selesai</x-badge>
                                @endif
                            </h3>
                            <p class="text-muted">{{ $step['text'] }}</p>
                        </div>
                        <x-button :href="$step['href']" :variant="$step['done'] ? 'secondary' : 'soft'" size="sm" class="max-sm:w-full">{{ $step['cta'] }}</x-button>
                    </li>
                @endforeach
            </ol>
        </x-card>

        <div class="space-y-6">
            <x-card aria-labelledby="jadwal-heading">
                <div class="flex items-center justify-between gap-2">
                    <h2 id="jadwal-heading" class="text-xl font-bold">Jadwal bimbingan</h2>
                    <a href="{{ route('schedule.index') }}" class="text-sm font-bold text-brand underline underline-offset-4">Semua</a>
                </div>
                @if ($nextMeeting)
                    <div class="mt-4 flex gap-3 rounded-xl bg-brand-soft p-4">
                        <x-icon name="calendar" class="mt-0.5 size-6 text-brand" />
                        <div>
                            <p class="font-bold text-brand">
                                @if ($nextMeeting->scheduled_at->isToday()) Hari ini, @elseif ($nextMeeting->scheduled_at->isTomorrow()) Besok, @endif
                                {{ $nextMeeting->scheduled_at->translatedFormat('l, d F Y, \\p\\u\\k\\u\\l H.i') }}
                            </p>
                            <p class="mt-1">Bertemu {{ $nextMeeting->counselor?->name ?? 'guru BK' }}</p>
                            <p class="text-sm text-muted">{{ $nextMeeting->topic }}</p>
                        </div>
                    </div>
                @else
                    <p class="mt-3 text-muted">Belum ada pertemuan yang dijadwalkan.</p>
                @endif
            </x-card>

            <x-card aria-labelledby="rujukan-heading">
                <div class="flex items-center justify-between gap-2">
                    <h2 id="rujukan-heading" class="text-xl font-bold">Rujukan terbaru</h2>
                    <a href="{{ route('referrals.index') }}" class="text-sm font-bold text-brand underline underline-offset-4">Semua</a>
                </div>
                @forelse ($referrals as $referral)
                    <div class="mt-4 rounded-xl bg-page p-3">
                        <p class="font-semibold">{{ $referral->topic }}</p>
                        <x-badge :tone="$referral->status === 'selesai' ? 'success' : ($referral->status === 'dijadwalkan' ? 'brand' : 'accent')" class="mt-1">{{ $referral->statusLabel() }}</x-badge>
                    </div>
                @empty
                    <p class="mt-3 text-muted">Belum ada permintaan rujukan.</p>
                @endforelse
            </x-card>

            <div class="rounded-2xl bg-brand-strong p-6 text-white">
                <x-icon name="accessibility" class="size-8" />
                <h2 class="mt-3 text-lg font-bold">Lebih nyaman dengan suara?</h2>
                <p class="mt-1 text-white/85">Buka "Tampilan &amp; suara" di bagian atas, lalu aktifkan "Bacakan otomatis".</p>
                <a href="{{ route('accessibility') }}" class="mt-4 inline-flex items-center gap-1 font-bold underline underline-offset-4">Panduan suara <x-icon name="arrow-right" class="size-4" /></a>
            </div>
        </div>
    </div>
</x-layouts.app>

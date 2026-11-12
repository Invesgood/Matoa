@php
    $dayLabel = function (string $date): string {
        $day = \Illuminate\Support\Carbon::parse($date);

        return match (true) {
            $day->isToday() => 'Hari ini · '.$day->translatedFormat('l, d F Y'),
            $day->isTomorrow() => 'Besok · '.$day->translatedFormat('l, d F Y'),
            default => $day->translatedFormat('l, d F Y'),
        };
    };
@endphp

<x-layouts.app title="Jadwal Bimbingan">
    <x-page-header eyebrow="Jadwal" title="Jadwal bimbingan"
        :description="$isCounselor
            ? 'Pertemuan dengan siswa yang sudah Anda jadwalkan, diurutkan dari yang paling dekat.'
            : 'Pertemuanmu dengan guru BK yang sudah dijadwalkan, diurutkan dari yang paling dekat.'" />

    @if ($overdue->isNotEmpty())
        <section aria-labelledby="terlewat-heading" class="mb-10">
            <div class="mb-3 flex items-center gap-2 rounded-2xl border border-danger/30 bg-danger-soft px-5 py-3 text-danger">
                <x-icon name="alert" />
                <h2 id="terlewat-heading" class="font-bold">
                    {{ $isCounselor
                        ? $overdue->count().' pertemuan sudah lewat tapi belum ditandai selesai'
                        : $overdue->count().' pertemuan sudah lewat. Jika belum sempat bertemu, hubungi guru BK-mu.' }}
                </h2>
            </div>
            <ul class="space-y-3">
                @foreach ($overdue as $meeting)
                    @include('schedule._meeting', ['overdue' => true])
                @endforeach
            </ul>
        </section>
    @endif

    @if ($upcomingByDay->isEmpty())
        <x-empty-state icon="calendar" title="Belum ada jadwal mendatang">
            @if ($isCounselor)
                Jadwalkan pertemuan dari halaman Rujukan, lalu jadwalnya akan muncul di sini.
                <x-slot:action><x-button :href="route('referrals.index', ['status' => 'menunggu'])" icon="users">Lihat rujukan menunggu</x-button></x-slot:action>
            @else
                Setelah guru BK menjadwalkan pertemuan dari rujukanmu, jadwalnya akan muncul di sini.
                <x-slot:action><x-button :href="route('referrals.create')" icon="plus">Ajukan rujukan</x-button></x-slot:action>
            @endif
        </x-empty-state>
    @else
        <div class="space-y-8">
            @foreach ($upcomingByDay as $date => $meetings)
                <section aria-labelledby="hari-{{ $date }}">
                    <h2 id="hari-{{ $date }}" class="mb-3 flex flex-wrap items-center gap-2 text-lg font-bold">
                        <x-icon name="calendar" class="text-brand" />
                        {{ $dayLabel($date) }}
                        <x-badge tone="brand">{{ $meetings->count() }} pertemuan</x-badge>
                    </h2>
                    <ul class="space-y-3">
                        @foreach ($meetings as $meeting)
                            @include('schedule._meeting')
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    @endif
</x-layouts.app>

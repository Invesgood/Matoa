<x-layouts.app title="Dasbor Guru BK">
    <p class="sr-only" data-voice-guide data-no-read>
        Anda berada di dasbor guru BK Nexa, {{ auth()->user()->name }}.
        Ada {{ $pendingCount }} rujukan menunggu tanggapan, {{ $scheduledCount }} pertemuan terjadwal, dan {{ $completedCount }} rujukan sudah selesai.
        Pilih menu dengan menekan angka.
        Tekan 1 untuk rujukan dari siswa.
        Tekan 2 untuk jadwal bimbingan.
        Tekan 3 untuk penyusunan RPL.
        Tekan 4 untuk laporan.
        Tekan 5 untuk informasi karier.
        Tekan 6 untuk membandingkan jurusan.
        Tekan Ctrl kapan saja untuk mengulang panduan ini.
        Di halaman mana pun, tekan 0 untuk kembali ke dasbor, dan tekan Ctrl untuk mendengarkan panduan halaman yang baru terbuka atau mengulangnya.
    </p>

    <x-page-header eyebrow="Dasbor guru BK" :title="'Selamat datang, '.auth()->user()->name"
        description="Pantau rujukan dari siswa yang memilih Anda dan siapkan layanan karier dengan bantuan Nexa." />

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-card>
            <div class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-xl bg-accent-soft text-accent"><x-icon name="users" class="size-6" /></span>
                <h2 class="font-bold">Rujukan menunggu</h2>
            </div>
            <p class="mt-4 text-5xl font-extrabold">{{ $pendingCount }}</p>
            <x-button :href="route('referrals.index', ['status' => 'menunggu'])" variant="soft" size="sm" class="mt-4">Tanggapi rujukan</x-button>
        </x-card>
        <x-card>
            <div class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-xl bg-brand-soft text-brand"><x-icon name="calendar" class="size-6" /></span>
                <h2 class="font-bold">Pertemuan terjadwal</h2>
            </div>
            <p class="mt-4 text-5xl font-extrabold">{{ $scheduledCount }}</p>
            <x-button :href="route('schedule.index')" variant="soft" size="sm" class="mt-4">Lihat jadwal</x-button>
        </x-card>
        <x-card>
            <div class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-xl bg-success-soft text-success"><x-icon name="check" class="size-6" /></span>
                <h2 class="font-bold">Rujukan selesai</h2>
            </div>
            <p class="mt-4 text-5xl font-extrabold">{{ $completedCount }}</p>
            <x-button :href="route('referrals.index', ['status' => 'selesai'])" variant="soft" size="sm" class="mt-4">Lihat yang selesai</x-button>
        </x-card>
        <x-card>
            <div class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-xl bg-brand-soft text-brand"><x-icon name="file-text" class="size-6" /></span>
                <h2 class="font-bold">RPL yang Anda susun</h2>
            </div>
            <p class="mt-4 text-5xl font-extrabold">{{ $servicePlanCount }}</p>
            <x-button :href="route('service-plans.create')" variant="soft" size="sm" icon="plus" class="mt-4">Buat draf RPL</x-button>
        </x-card>
    </div>

    <x-card class="mt-6" aria-labelledby="terbaru-heading">
        <h2 id="terbaru-heading" class="text-xl font-bold">Rujukan terbaru untuk Anda yang menunggu</h2>
        @if ($pendingReferrals->isEmpty())
            <p class="mt-3 text-muted">Tidak ada rujukan yang menunggu tanggapan Anda.</p>
        @else
            <ul class="mt-4 divide-y divide-line">
                @foreach ($pendingReferrals as $referral)
                    <li class="flex flex-wrap items-center gap-4 py-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-accent-soft font-bold text-accent" aria-hidden="true">{{ Str::upper(Str::substr($referral->student->name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold">{{ $referral->student->name }}@if ($referral->student->class_name) <span class="font-normal text-muted">({{ $referral->student->class_name }})</span>@endif: {{ $referral->topic }}</p>
                            <p class="text-sm text-muted">{{ $referral->sourceLabel() }} · {{ $referral->created_at->diffForHumans() }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
            <x-button :href="route('referrals.index', ['status' => 'menunggu'])" variant="secondary" size="sm" icon="arrow-right" class="mt-2">Lihat semua</x-button>
        @endif
    </x-card>

    <div class="mt-6">
        <x-feature-card icon="book" title="Informasi karier" :href="route('careers.index')">
            Tinjau informasi jurusan yang dibaca siswa beserta sumber dan tanggal pembaruannya.
        </x-feature-card>
    </div>
</x-layouts.app>

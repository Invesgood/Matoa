<x-layouts.app title="Dasbor Guru BK">
    <x-page-header :title="'Selamat datang, '.auth()->user()->name"
        description="Pantau rujukan siswa dan siapkan layanan karier dengan bantuan CARIS AI." />

    <div class="grid gap-6 sm:grid-cols-2">
        <x-card>
            <h2 class="text-lg font-semibold">Rujukan menunggu</h2>
            <p class="mt-2 text-4xl font-semibold">{{ $pendingCount }}</p>
            <a href="{{ route('referrals.index', ['status' => 'menunggu']) }}" class="mt-3 inline-block font-medium text-brand underline">Tanggapi rujukan</a>
        </x-card>
        <x-card>
            <h2 class="text-lg font-semibold">RPL yang Anda susun</h2>
            <p class="mt-2 text-4xl font-semibold">{{ $servicePlanCount }}</p>
            <a href="{{ route('service-plans.create') }}" class="mt-3 inline-block font-medium text-brand underline">Buat draf RPL baru</a>
        </x-card>
    </div>

    <x-card class="mt-6" aria-labelledby="terbaru-heading">
        <h2 id="terbaru-heading" class="text-xl font-semibold">Rujukan terbaru yang menunggu</h2>
        @if ($pendingReferrals->isEmpty())
            <p class="mt-3 text-muted">Tidak ada rujukan yang menunggu.</p>
        @else
            <ul class="mt-3 divide-y divide-line">
                @foreach ($pendingReferrals as $referral)
                    <li class="py-3">
                        <p class="font-medium">{{ $referral->student->name }} @if ($referral->student->class_name) ({{ $referral->student->class_name }}) @endif: {{ $referral->topic }}</p>
                        <p class="text-sm text-muted">{{ $referral->sourceLabel() }} · {{ $referral->created_at->diffForHumans() }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
</x-layouts.app>

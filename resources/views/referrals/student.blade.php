<x-layouts.app title="Rujukan Guru BK">
    <x-page-header title="Rujukan ke guru BK" description="Pantau permintaan sesi konseling yang kamu ajukan.">
        <x-button :href="route('referrals.create')">Ajukan rujukan baru</x-button>
    </x-page-header>

    @if ($referrals->isEmpty())
        <x-card><p class="text-muted">Kamu belum mengajukan rujukan.</p></x-card>
    @else
        <ul class="space-y-4">
            @foreach ($referrals as $referral)
                <li class="rounded-xl border border-line bg-card p-5">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h2 class="text-lg font-semibold">{{ $referral->topic }}</h2>
                        <span class="rounded-full bg-brand-soft px-3 py-1 text-sm font-medium">Status: {{ $referral->statusLabel() }}</span>
                    </div>
                    <p class="text-sm text-muted">{{ $referral->sourceLabel() }} · diajukan {{ $referral->created_at->translatedFormat('d F Y') }}</p>
                    <p class="mt-3 whitespace-pre-line">{{ $referral->message }}</p>
                    @if ($referral->scheduled_at)
                        <p class="mt-3 font-medium">Jadwal pertemuan: {{ $referral->scheduled_at->translatedFormat('l, d F Y, H.i') }}</p>
                    @endif
                    @if ($referral->counselor_note)
                        <div class="mt-3 rounded-lg bg-brand-soft p-3">
                            <p class="text-sm font-semibold">Catatan dari {{ $referral->counselor?->name ?? 'guru BK' }}:</p>
                            <p class="whitespace-pre-line">{{ $referral->counselor_note }}</p>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

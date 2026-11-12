<x-layouts.app title="Rujukan Guru BK">
    <x-page-header eyebrow="Rujukan" title="Rujukan ke guru BK" description="Pantau permintaan sesi konseling yang kamu ajukan.">
        <x-button :href="route('referrals.create')" icon="plus">Ajukan rujukan</x-button>
    </x-page-header>

    @include('referrals._status-filter')

    @if ($referrals->isEmpty() && $status)
        <x-empty-state icon="users" title="Tidak ada rujukan">Belum ada rujukanmu dengan status "{{ \App\Models\Referral::STATUSES[$status] }}".</x-empty-state>
    @elseif ($referrals->isEmpty())
        <x-empty-state icon="users" title="Belum ada rujukan">
            Kalau kamu ingin berdiskusi langsung dengan guru BK, ajukan rujukan kapan saja.
            <x-slot:action><x-button :href="route('referrals.create')" icon="plus">Ajukan rujukan</x-button></x-slot:action>
        </x-empty-state>
    @else
        <ul class="space-y-4">
            @foreach ($referrals as $referral)
                <li class="rounded-2xl border border-line bg-card p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold">{{ $referral->topic }}</h2>
                            <p class="text-sm text-muted">{{ $referral->sourceLabel() }} · diajukan {{ $referral->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                        <span><span class="sr-only">Status: </span>@include('referrals._status')</span>
                    </div>
                    <p class="mt-4 whitespace-pre-line">{{ $referral->message }}</p>
                    @if ($referral->counselor)
                        <p class="mt-3 flex items-center gap-2 text-sm font-semibold text-brand"><x-icon name="user" class="size-4" /> Guru BK: {{ $referral->counselor->name }}</p>
                    @endif
                    @if ($referral->scheduled_at)
                        <p class="mt-4 flex items-center gap-2 rounded-xl bg-brand-soft px-4 py-3 font-bold text-brand">
                            <x-icon name="calendar" /> Jadwal pertemuan: {{ $referral->scheduled_at->translatedFormat('l, d F Y, \\p\\u\\k\\u\\l H.i') }}
                        </p>
                    @endif
                    @if ($referral->counselor_note)
                        <div class="mt-4 rounded-xl border border-line bg-page p-4">
                            <p class="text-sm font-bold">Catatan dari {{ $referral->counselor?->name ?? 'guru BK' }}</p>
                            <p class="mt-1 whitespace-pre-line">{{ $referral->counselor_note }}</p>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

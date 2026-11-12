@php
    $who = $isCounselor ? $meeting->student->name : ($meeting->counselor?->name ?? 'Guru BK');
@endphp

<li class="flex flex-wrap items-start gap-4 rounded-2xl border border-line bg-card p-5 shadow-sm">
    <div @class(['grid w-24 shrink-0 place-items-center rounded-xl py-2 text-center', 'bg-danger-soft text-danger' => $overdue ?? false, 'bg-brand-soft text-brand' => ! ($overdue ?? false)])>
        <span class="text-xs font-bold uppercase">Pukul</span>
        <span class="text-xl font-extrabold">{{ $meeting->scheduled_at->format('H.i') }}</span>
        @if ($overdue ?? false)
            <span class="text-xs font-bold">{{ $meeting->scheduled_at->translatedFormat('d M') }}</span>
        @endif
    </div>
    <div class="min-w-0 flex-1">
        <h3 class="font-bold">
            @if ($isCounselor)
                {{ $who }}@if ($meeting->student->class_name) <span class="font-medium text-muted">· {{ $meeting->student->class_name }}</span>@endif
            @else
                Bertemu {{ $who }}
            @endif
        </h3>
        <p class="font-semibold">{{ $meeting->topic }}</p>
        @if ($isCounselor && $meeting->preferred_contact)
            <p class="mt-1 text-sm text-muted">Siswa ingin bertemu: {{ $meeting->preferred_contact }}</p>
        @endif
        @if ($meeting->counselor_note)
            <p class="mt-1 text-sm whitespace-pre-line text-muted">{{ $isCounselor ? 'Catatan' : 'Catatan dari guru BK' }}: {{ $meeting->counselor_note }}</p>
        @endif
    </div>
    @if ($isCounselor)
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('referrals.update', $meeting) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="selesai">
                <x-button size="sm" icon="check">Tandai selesai<span class="sr-only"> pertemuan dengan {{ $who }}</span></x-button>
            </form>
            <x-button :href="route('referrals.index').'#rujukan-'.$meeting->id" variant="secondary" size="sm" icon="calendar">
                Ubah jadwal<span class="sr-only"> pertemuan dengan {{ $who }}</span>
            </x-button>
        </div>
    @endif
</li>

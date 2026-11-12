{{--
    Response area on a referral card for the guru BK, by status:
    menunggu → open form; dijadwalkan → summary + "Tandai selesai" / "Ubah jadwal"; selesai → read-only + "Ubah catatan".
--}}
@php
    $id = $referral->id;
    $name = $referral->student->name;
    $fieldClass = 'mt-1.5 block min-h-12 w-full rounded-xl border border-line bg-card px-3 focus:border-brand';
@endphp

@if ($referral->status === 'menunggu')
    <form method="POST" action="{{ route('referrals.update', $referral) }}" class="mt-5 grid gap-4 rounded-2xl border border-accent/30 bg-accent-soft p-4 sm:grid-cols-2">
        @csrf
        @method('PATCH')
        <p class="font-bold sm:col-span-2">Tanggapi rujukan ini</p>
        <div>
            <label for="status-{{ $id }}" class="block font-semibold">Status</label>
            <select id="status-{{ $id }}" name="status" class="{{ $fieldClass }}">
                @foreach (\App\Models\Referral::RESPONSE_STATUSES as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="scheduled-{{ $id }}" class="block font-semibold">Jadwal pertemuan <span class="font-normal text-muted">(wajib jika dijadwalkan)</span></label>
            <input id="scheduled-{{ $id }}" type="datetime-local" name="scheduled_at" class="{{ $fieldClass }}">
        </div>
        <div class="sm:col-span-2">
            <label for="note-{{ $id }}" class="block font-semibold">Catatan untuk siswa</label>
            <textarea id="note-{{ $id }}" name="counselor_note" rows="3" class="{{ $fieldClass }} py-2"></textarea>
        </div>
        <div><x-button icon="send">Kirim tanggapan<span class="sr-only"> untuk {{ $name }}</span></x-button></div>
    </form>
@else
    <div class="mt-5 rounded-2xl border border-line bg-page p-4">
        <dl class="grid gap-3 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-bold text-muted">Jadwal pertemuan</dt>
                <dd class="mt-0.5 flex items-center gap-2 font-semibold">
                    <x-icon name="calendar" class="size-4 text-brand" />
                    {{ $referral->scheduled_at?->translatedFormat('l, d F Y, \\p\\u\\k\\u\\l H.i') ?? 'Tidak dijadwalkan' }}
                </dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-bold text-muted">Catatan untuk siswa</dt>
                <dd class="mt-0.5 whitespace-pre-line">{{ $referral->counselor_note ?: '–' }}</dd>
            </div>
        </dl>

        <div class="mt-4 flex flex-wrap gap-2 border-t border-line pt-4">
            @if ($referral->status === 'dijadwalkan')
                <form method="POST" action="{{ route('referrals.update', $referral) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="selesai">
                    <x-button size="sm" icon="check">Tandai selesai<span class="sr-only"> rujukan {{ $name }}</span></x-button>
                </form>
                <x-button type="button" variant="secondary" size="sm" icon="calendar" data-disclosure="edit-{{ $id }}" aria-expanded="false" aria-controls="edit-{{ $id }}">
                    Ubah jadwal<span class="sr-only"> rujukan {{ $name }}</span>
                </x-button>
            @else
                <x-button type="button" variant="ghost" size="sm" icon="pencil" data-disclosure="edit-{{ $id }}" aria-expanded="false" aria-controls="edit-{{ $id }}">
                    Ubah catatan<span class="sr-only"> rujukan {{ $name }}</span>
                </x-button>
            @endif
        </div>

        <form id="edit-{{ $id }}" hidden method="POST" action="{{ route('referrals.update', $referral) }}" class="mt-4 grid gap-4 sm:grid-cols-2">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="{{ $referral->status }}">
            @if ($referral->status === 'dijadwalkan')
                <div>
                    <label for="scheduled-{{ $id }}" class="block font-semibold">Jadwal baru</label>
                    <input id="scheduled-{{ $id }}" type="datetime-local" name="scheduled_at" required value="{{ $referral->scheduled_at?->format('Y-m-d\TH:i') }}" class="{{ $fieldClass }}">
                </div>
            @endif
            <div class="sm:col-span-2">
                <label for="note-{{ $id }}" class="block font-semibold">Catatan untuk siswa</label>
                <textarea id="note-{{ $id }}" name="counselor_note" rows="3" class="{{ $fieldClass }} py-2">{{ $referral->counselor_note }}</textarea>
            </div>
            <div><x-button icon="check">Simpan perubahan<span class="sr-only"> rujukan {{ $name }}</span></x-button></div>
        </form>
    </div>
@endif

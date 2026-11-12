<x-layouts.app title="Rujukan Siswa">
    <x-page-header eyebrow="Rujukan" title="Rujukan dari siswa" description="Tanggapi permintaan siswa, jadwalkan pertemuan, dan catat tindak lanjut." />

    <nav aria-label="Saring status" class="mb-6">
        <ul class="flex flex-wrap gap-2">
            @foreach (['' => 'Semua'] + \App\Models\Referral::STATUSES as $value => $label)
                @php($isActive = ($status ?? '') === $value)
                <li>
                    <a href="{{ route('referrals.index', $value ? ['status' => $value] : []) }}" @if ($isActive) aria-current="page" @endif
                        @class(['inline-flex min-h-10 items-center rounded-full border px-4 text-sm font-bold transition-colors', 'border-brand bg-brand text-brand-ink' => $isActive, 'border-line bg-card text-muted hover:border-brand hover:text-brand' => ! $isActive])>{{ $label }}</a>
                </li>
            @endforeach
        </ul>
    </nav>

    <x-error-summary />

    @if ($referrals->isEmpty())
        <x-empty-state icon="users" title="Tidak ada rujukan">Belum ada rujukan dengan status ini.</x-empty-state>
    @else
        <ul class="space-y-5">
            @foreach ($referrals as $referral)
                <li class="rounded-2xl border border-line bg-card p-6 shadow-sm">
                    <div class="flex flex-wrap items-start gap-4">
                        <span class="grid size-11 shrink-0 place-items-center rounded-full bg-accent-soft font-bold text-accent" aria-hidden="true">{{ Str::upper(Str::substr($referral->student->name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1">
                            <h2 class="text-lg font-bold">{{ $referral->student->name }}@if ($referral->student->class_name) <span class="font-medium text-muted">· {{ $referral->student->class_name }}</span>@endif</h2>
                            <p class="font-semibold">{{ $referral->topic }}</p>
                            <p class="text-sm text-muted">
                                {{ $referral->sourceLabel() }} · diajukan {{ $referral->created_at->translatedFormat('d F Y, H.i') }}
                                @if ($referral->student->latestAssessment) · kode minat terakhir: <strong>{{ $referral->student->latestAssessment->top_codes }}</strong> @endif
                            </p>
                        </div>
                        @include('referrals._status')
                    </div>
                    <p class="mt-4 whitespace-pre-line">{{ $referral->message }}</p>
                    @if ($referral->preferred_contact)
                        <p class="mt-3 flex items-center gap-2 text-sm"><x-icon name="clock" class="size-4 text-brand" /><strong>Preferensi waktu/cara:</strong> {{ $referral->preferred_contact }}</p>
                    @endif
                    @if ($referral->student->latestAssessment?->reflection)
                        <details class="mt-3 rounded-xl bg-page p-3">
                            <summary class="font-semibold">Refleksi asesmen siswa</summary>
                            <p class="mt-2 whitespace-pre-line text-muted">{{ $referral->student->latestAssessment->reflection }}</p>
                        </details>
                    @endif

                    <form method="POST" action="{{ route('referrals.update', $referral) }}" class="mt-5 grid gap-4 rounded-2xl border border-line bg-page p-4 sm:grid-cols-2">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status-{{ $referral->id }}" class="block font-semibold">Status</label>
                            <select id="status-{{ $referral->id }}" name="status" class="mt-1.5 block min-h-12 w-full rounded-xl border border-line bg-card px-3 focus:border-brand">
                                @foreach (\App\Models\Referral::STATUSES as $value => $label)
                                    <option value="{{ $value }}" @selected($referral->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="scheduled-{{ $referral->id }}" class="block font-semibold">Jadwal pertemuan</label>
                            <input id="scheduled-{{ $referral->id }}" type="datetime-local" name="scheduled_at" value="{{ $referral->scheduled_at?->format('Y-m-d\TH:i') }}"
                                class="mt-1.5 block min-h-12 w-full rounded-xl border border-line bg-card px-3 focus:border-brand">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="note-{{ $referral->id }}" class="block font-semibold">Catatan untuk siswa</label>
                            <textarea id="note-{{ $referral->id }}" name="counselor_note" rows="3" class="mt-1.5 block w-full rounded-xl border border-line bg-card px-3 py-2 focus:border-brand">{{ $referral->counselor_note }}</textarea>
                        </div>
                        <div><x-button icon="check">Simpan tanggapan<span class="sr-only"> untuk {{ $referral->student->name }}</span></x-button></div>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

<x-layouts.app title="Rujukan Siswa">
    <x-page-header title="Rujukan dari siswa" description="Tanggapi permintaan siswa, jadwalkan pertemuan, dan catat tindak lanjut." />

    <nav aria-label="Saring status" class="mb-6">
        <ul class="flex flex-wrap gap-2">
            <x-nav-link :href="route('referrals.index')" :active="$status === null" class="border border-line">Semua</x-nav-link>
            @foreach (\App\Models\Referral::STATUSES as $value => $label)
                <x-nav-link :href="route('referrals.index', ['status' => $value])" :active="$status === $value" class="border border-line">{{ $label }}</x-nav-link>
            @endforeach
        </ul>
    </nav>

    <x-error-summary />

    @if ($referrals->isEmpty())
        <x-card><p class="text-muted">Tidak ada rujukan.</p></x-card>
    @else
        <ul class="space-y-4">
            @foreach ($referrals as $referral)
                <li class="rounded-xl border border-line bg-card p-5">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h2 class="text-lg font-semibold">{{ $referral->student->name }}@if ($referral->student->class_name), {{ $referral->student->class_name }}@endif: {{ $referral->topic }}</h2>
                        <span class="rounded-full bg-brand-soft px-3 py-1 text-sm font-medium">{{ $referral->statusLabel() }}</span>
                    </div>
                    <p class="text-sm text-muted">
                        {{ $referral->sourceLabel() }} · diajukan {{ $referral->created_at->translatedFormat('d F Y, H.i') }}
                        @if ($referral->student->latestAssessment) · kode minat terakhir: {{ $referral->student->latestAssessment->top_codes }} @endif
                    </p>
                    <p class="mt-3 whitespace-pre-line">{{ $referral->message }}</p>
                    @if ($referral->preferred_contact)
                        <p class="mt-2 text-sm"><strong>Preferensi waktu/cara:</strong> {{ $referral->preferred_contact }}</p>
                    @endif
                    @if ($referral->student->latestAssessment?->reflection)
                        <details class="mt-3">
                            <summary class="cursor-pointer font-medium">Refleksi asesmen siswa</summary>
                            <p class="mt-2 whitespace-pre-line text-muted">{{ $referral->student->latestAssessment->reflection }}</p>
                        </details>
                    @endif

                    <form method="POST" action="{{ route('referrals.update', $referral) }}" class="mt-4 grid gap-3 border-t border-line pt-4 sm:grid-cols-2">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status-{{ $referral->id }}" class="block font-medium">Status</label>
                            <select id="status-{{ $referral->id }}" name="status" class="mt-1 block w-full rounded-md border border-line bg-card px-3 py-2">
                                @foreach (\App\Models\Referral::STATUSES as $value => $label)
                                    <option value="{{ $value }}" @selected($referral->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="scheduled-{{ $referral->id }}" class="block font-medium">Jadwal pertemuan</label>
                            <input id="scheduled-{{ $referral->id }}" type="datetime-local" name="scheduled_at" value="{{ $referral->scheduled_at?->format('Y-m-d\TH:i') }}"
                                class="mt-1 block w-full rounded-md border border-line bg-card px-3 py-2">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="note-{{ $referral->id }}" class="block font-medium">Catatan untuk siswa</label>
                            <textarea id="note-{{ $referral->id }}" name="counselor_note" rows="3" class="mt-1 block w-full rounded-md border border-line bg-card px-3 py-2">{{ $referral->counselor_note }}</textarea>
                        </div>
                        <div><x-button>Simpan tanggapan<span class="sr-only"> untuk {{ $referral->student->name }}</span></x-button></div>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

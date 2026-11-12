<x-layouts.app title="Rujukan Siswa">
    <x-page-header eyebrow="Rujukan" title="Rujukan untuk Anda"
        description="Siswa yang memilih Anda sebagai guru BK. Jadwalkan pertemuan dan catat tindak lanjutnya." />

    @include('referrals._status-filter')

    <x-error-summary />

    @if ($referrals->isEmpty())
        <x-empty-state icon="users" title="Tidak ada rujukan">Belum ada siswa yang memilih Anda dengan status ini.</x-empty-state>
    @else
        <ul class="space-y-5">
            @foreach ($referrals as $referral)
                <li id="rujukan-{{ $referral->id }}" class="scroll-mt-24 rounded-2xl border border-line bg-card p-6 shadow-sm target:border-brand target:ring-2 target:ring-brand/30">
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
                    @if ($referral->counselor_id === null)
                        <p class="mt-3 flex items-center gap-2 text-sm font-semibold text-accent"><x-icon name="info" class="size-4" /> Rujukan lama tanpa pilihan guru BK. Guru BK pertama yang menanggapi akan tercatat sebagai penanggung jawab.</p>
                    @endif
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

                    @include('referrals._response')
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

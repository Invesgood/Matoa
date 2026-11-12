<x-layouts.app title="Ajukan Rujukan">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('referrals.index') }}" class="mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> Rujukan saya</a>
        <x-page-header eyebrow="Rujukan" title="Ajukan sesi dengan guru BK"
            description="Pilih guru BK, lalu ceritakan apa yang ingin kamu bahas. Guru BK akan menanggapi dan menjadwalkan pertemuan." />
        <x-error-summary />
        <x-card>
            <p class="mb-6 flex items-center gap-2 rounded-xl bg-brand-soft px-4 py-3 text-sm font-semibold text-brand">
                <x-icon name="heart" class="size-4" /> Isi permintaanmu hanya dapat dilihat oleh guru BK yang kamu pilih.
            </p>
            <form method="POST" action="{{ route('referrals.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="source" value="{{ old('source', $source) }}">

                <fieldset @error('counselor_id') aria-invalid="true" aria-describedby="counselor-error" @enderror>
                    <legend class="font-semibold">
                        Pilih guru BK yang ingin kamu temui
                        <span class="text-danger" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>
                    </legend>
                    <p class="mt-1 text-sm text-muted">Pilih guru yang membuatmu paling nyaman untuk bercerita.</p>
                    @if ($counselors->isEmpty())
                        <p class="mt-3 rounded-xl bg-danger-soft px-4 py-3 font-semibold text-danger">Belum ada akun guru BK. Hubungi pihak sekolah.</p>
                    @else
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach ($counselors as $counselor)
                                <label class="flex min-h-14 items-center gap-3 rounded-xl border-2 border-line px-4 py-2 transition-colors hover:border-brand/50 has-checked:border-brand has-checked:bg-brand-soft has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                                    <input type="radio" name="counselor_id" value="{{ $counselor->id }}" class="size-5 accent-brand focus-visible:outline-none" required
                                        @checked((string) old('counselor_id') === (string) $counselor->id)>
                                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-accent-soft font-bold text-accent" aria-hidden="true">{{ Str::upper(Str::substr($counselor->name, 0, 1)) }}</span>
                                    <span class="font-semibold">{{ $counselor->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    @error('counselor_id')
                        <p id="counselor-error" class="mt-2 flex items-center gap-1.5 text-sm font-semibold text-danger"><x-icon name="alert" class="size-4" />{{ $message }}</p>
                    @enderror
                </fieldset>

                <x-field name="topic" label="Topik" :value="$topic" required maxlength="150" placeholder="Contoh: Bingung memilih jurusan" />
                <x-field type="textarea" name="message" label="Apa yang ingin kamu bahas?" rows="6" required
                    hint="Misalnya hasil asesmen, pilihan jurusan yang membuatmu ragu, atau hal lain yang mengganggu pikiranmu." />
                <x-field name="preferred_contact" label="Waktu atau cara yang kamu sukai untuk bertemu" hint="Opsional. Contoh: jam istirahat hari Selasa." />
                <x-button size="lg" icon="send">Kirim permintaan</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.app>

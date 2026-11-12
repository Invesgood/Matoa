<x-layouts.app title="Ajukan Rujukan">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('referrals.index') }}" class="mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> Rujukan saya</a>
        <x-page-header eyebrow="Rujukan" title="Ajukan sesi dengan guru BK"
            description="Ceritakan apa yang ingin kamu bahas. Guru BK akan menanggapi dan menjadwalkan pertemuan." />
        <x-error-summary />
        <x-card>
            <p class="mb-6 flex items-center gap-2 rounded-xl bg-brand-soft px-4 py-3 text-sm font-semibold text-brand">
                <x-icon name="heart" class="size-4" /> Isi permintaanmu hanya dapat dilihat oleh guru BK.
            </p>
            <form method="POST" action="{{ route('referrals.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="source" value="{{ old('source', $source) }}">
                <x-field name="topic" label="Topik" :value="$topic" required maxlength="150" placeholder="Contoh: Bingung memilih jurusan" />
                <x-field type="textarea" name="message" label="Apa yang ingin kamu bahas?" rows="6" required
                    hint="Misalnya hasil asesmen, pilihan jurusan yang membuatmu ragu, atau hal lain yang mengganggu pikiranmu." />
                <x-field name="preferred_contact" label="Waktu atau cara yang kamu sukai untuk bertemu" hint="Opsional. Contoh: jam istirahat hari Selasa." />
                <x-button size="lg" icon="send">Kirim permintaan</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.app>

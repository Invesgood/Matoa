<x-layouts.app title="Ajukan Rujukan">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Ajukan rujukan ke guru BK"
            description="Ceritakan apa yang ingin kamu bahas. Guru BK akan menanggapi dan menjadwalkan pertemuan. Isi permintaanmu hanya dapat dilihat oleh guru BK." />
        <x-error-summary />
        <x-card>
            <form method="POST" action="{{ route('referrals.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="source" value="{{ old('source', $source) }}">
                <x-field name="topic" label="Topik" :value="$topic" required maxlength="150" />
                <x-field type="textarea" name="message" label="Apa yang ingin kamu bahas?" rows="6" required
                    hint="Misalnya hasil asesmen, pilihan jurusan yang membuatmu ragu, atau hal lain yang mengganggu pikiranmu." />
                <x-field name="preferred_contact" label="Waktu atau cara yang kamu sukai untuk bertemu" hint="Opsional. Contoh: jam istirahat hari Selasa." />
                <x-button>Kirim permintaan</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.app>

<x-layouts.app title="Buat Draf RPL">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Buat draf RPL bidang karier" description="AI akan menyusun draf lengkap dalam beberapa detik hingga satu menit. Draf wajib ditinjau guru BK sebelum digunakan." />
        <x-error-summary />
        <x-card>
            <form method="POST" action="{{ route('service-plans.store') }}" class="space-y-4" onsubmit="this.querySelector('[type=submit]').disabled = true; document.getElementById('rpl-status').textContent = 'Sedang menyusun draf RPL, mohon tunggu...';">
                @csrf
                <x-field name="topic" label="Topik layanan" required hint="Contoh: Mengenal diri untuk memilih jurusan kuliah" />
                <x-field type="select" name="service_type" label="Komponen layanan" required>
                    @foreach ($serviceTypes as $value => $label)
                        <option value="{{ $value }}" @selected(old('service_type') === $value)>{{ $label }}</option>
                    @endforeach
                </x-field>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="class_level" label="Fase/kelas" required hint="Contoh: Fase F, kelas XII" />
                    <x-field type="number" name="duration_minutes" label="Alokasi waktu (menit)" value="45" min="10" max="180" required />
                </div>
                <x-field name="method" label="Metode/teknik" required hint="Contoh: diskusi kelompok, ceramah interaktif, eksplorasi CARIS AI" />
                <x-field type="textarea" name="notes" label="Catatan tambahan" rows="4"
                    hint="Opsional. Contoh: ada 2 siswa tunanetra di kelas, sekolah memiliki lab komputer." />
                <x-button>Susun draf RPL</x-button>
                <p id="rpl-status" role="status" class="text-muted"></p>
            </form>
        </x-card>
    </div>
</x-layouts.app>

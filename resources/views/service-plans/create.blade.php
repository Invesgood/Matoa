<x-layouts.app title="Buat Draf RPL">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('service-plans.index') }}" class="mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> Semua RPL</a>
        <x-page-header eyebrow="RPL bidang karier" title="Buat draf RPL"
            description="AI menyusun draf lengkap dalam beberapa detik hingga satu menit. Draf wajib ditinjau guru BK sebelum digunakan." />
        <x-error-summary />
        <x-card>
            <form method="POST" action="{{ route('service-plans.store') }}" class="space-y-5"
                onsubmit="const b = this.querySelector('[type=submit]'); b.disabled = true; b.lastChild.textContent = ' Sedang menyusun...'; document.getElementById('rpl-status').textContent = 'Sedang menyusun draf RPL, mohon tunggu sekitar satu menit.';">
                @csrf
                <x-field name="school_name" label="Satuan pendidikan (nama sekolah)" :value="$lastSchoolName" required placeholder="SMA Negeri 1 Bandung"
                    hint="Diisi sekali, berikutnya terisi otomatis." />
                <x-field name="topic" label="Topik layanan" required placeholder="Mengenal diri untuk memilih jurusan kuliah" />
                <x-field type="select" name="service_type" label="Komponen layanan" required>
                    @foreach ($serviceTypes as $value => $label)
                        <option value="{{ $value }}" @selected(old('service_type') === $value)>{{ $label }}</option>
                    @endforeach
                </x-field>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-field name="class_level" label="Kelas" required placeholder="XII" />
                    <x-field type="number" name="duration_minutes" label="Alokasi waktu (menit)" value="45" min="10" max="180" required />
                </div>
                <x-field name="method" label="Metode/teknik" required placeholder="Diskusi kelompok, eksplorasi Nexa" />
                <x-field type="textarea" name="notes" label="Catatan tambahan" rows="4"
                    hint="Opsional. Contoh: ada 2 siswa tunanetra di kelas, sekolah memiliki lab komputer." />
                <div class="flex flex-wrap items-center gap-4 border-t border-line pt-5">
                    <x-button size="lg" icon="sparkles">Susun draf RPL</x-button>
                    <p id="rpl-status" role="status" class="font-semibold text-brand"></p>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>

{{-- Shared fields for adding and editing a career (guru BK only). --}}
@php
    $updatedAt = old('source_updated_at', $career->source_updated_at?->toDateString());
@endphp

<x-card>
    <h2 class="text-lg font-bold">Informasi jurusan</h2>
    <div class="mt-4 space-y-5">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="name" label="Nama jurusan" :value="$career->name" required placeholder="Farmasi" />
            <x-field name="field" label="Rumpun" :value="$career->field" required list="daftar-rumpun" placeholder="Pilih atau ketik rumpun baru" />
            <datalist id="daftar-rumpun">
                @foreach ($fields as $existingField)
                    <option value="{{ $existingField }}"></option>
                @endforeach
            </datalist>
        </div>
        <x-field name="riasec_codes" label="Kode minat RIASEC" :value="$career->riasec_codes" required maxlength="3" class="uppercase sm:max-w-40"
            hint="1–3 huruf dari R (Realistis), I (Investigatif), A (Artistik), S (Sosial), E (Enterprising), C (Konvensional), urut dari yang paling kuat. Contoh: IRC." />
        <x-field type="textarea" name="summary" label="Ringkasan" :value="$career->summary" rows="2" required />
        <x-field type="textarea" name="study_topics" label="Yang dipelajari" :value="$career->study_topics" rows="3" required />
        <x-field name="supporting_subjects" label="Mata pelajaran pendukung" :value="$career->supporting_subjects" required placeholder="Kimia, Biologi, Matematika." />
        <x-field type="textarea" name="career_prospects" label="Prospek karier" :value="$career->career_prospects" rows="3" required />
        <x-field type="textarea" name="skills_needed" label="Keterampilan yang dibutuhkan" :value="$career->skills_needed" rows="2" required />
    </div>
</x-card>

<x-card class="mt-6">
    <h2 class="text-lg font-bold">Sumber informasi</h2>
    <p class="mt-1 text-muted">Wajib diisi agar siswa tahu dari mana informasi ini berasal dan kapan terakhir dicek.</p>
    <div class="mt-4 space-y-5">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="source_name" label="Nama sumber" :value="$career->source_name" required placeholder="PDDikti Kemdiktisaintek" />
            <x-field type="url" name="source_url" label="Tautan sumber" :value="$career->source_url" required placeholder="https://pddikti.kemdiktisaintek.go.id/" />
        </div>
        <div class="flex flex-wrap items-end gap-3">
            <div class="w-full sm:w-80">
                <x-field type="date" name="source_updated_at" label="Tanggal pembaruan" :value="$updatedAt" required max="{{ now()->toDateString() }}"
                    hint="Tanggal terakhir isi jurusan ini dicocokkan dengan sumbernya." />
            </div>
            <button type="button" class="mb-0.5 inline-flex min-h-11 items-center gap-2 rounded-xl border-2 border-line px-4 font-semibold hover:border-brand hover:text-brand"
                onclick="document.getElementById('field-source_updated_at').value = '{{ now()->toDateString() }}'">
                <x-icon name="calendar" class="size-5" /> Hari ini
            </button>
        </div>
    </div>
</x-card>

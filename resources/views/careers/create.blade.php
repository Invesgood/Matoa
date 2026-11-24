<x-layouts.app title="Tambah Jurusan">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('careers.index') }}" class="mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> Semua jurusan</a>
        <x-page-header eyebrow="Informasi karier" title="Tambah jurusan"
            description="Jurusan baru langsung tampil untuk siswa di Informasi Karier, Perbandingan, dan rekomendasi asesmen." />
        <x-error-summary />
        <form method="POST" action="{{ route('careers.store') }}">
            @csrf
            @include('careers._form')
            <div class="mt-6 flex flex-wrap gap-3">
                <x-button size="lg" icon="plus">Simpan jurusan</x-button>
                <x-button :href="route('careers.index')" variant="secondary" size="lg">Batal</x-button>
            </div>
        </form>
    </div>
</x-layouts.app>

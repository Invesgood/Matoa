<x-layouts.app :title="'Sunting '.$career->name">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('careers.show', $career) }}" class="mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> {{ $career->name }}</a>
        <x-page-header eyebrow="Informasi karier" :title="'Sunting '.$career->name"
            description="Periksa isi dengan sumbernya, lalu perbarui tanggal pembaruan agar siswa tahu informasinya masih terkini." />
        <x-error-summary />
        <form method="POST" action="{{ route('careers.update', $career) }}">
            @csrf
            @method('PUT')
            @include('careers._form')
            <div class="mt-6 flex flex-wrap gap-3">
                <x-button size="lg" icon="check">Simpan perubahan</x-button>
                <x-button :href="route('careers.show', $career)" variant="secondary" size="lg">Batal</x-button>
            </div>
        </form>
    </div>
</x-layouts.app>

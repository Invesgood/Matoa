<x-layouts.app title="Informasi Karier">
    <x-page-header title="Informasi karier dan jurusan"
        description="Setiap informasi mencantumkan sumber dan tanggal pembaruan. Data seperti biaya, daya tampung, dan jalur masuk selalu cek ulang ke situs resmi kampus." readTarget="#daftar-jurusan">
        <x-button :href="route('careers.compare')" variant="secondary">Bandingkan jurusan</x-button>
    </x-page-header>

    <form method="GET" action="{{ route('careers.index') }}" role="search" aria-label="Cari jurusan" class="mb-6 grid gap-3 rounded-xl border border-line bg-card p-4 sm:grid-cols-[2fr_1fr_auto] sm:items-end">
        <x-field name="q" label="Kata kunci" :value="$filters['q'] ?? ''" hint="Contoh: kesehatan, desain, data" />
        <x-field type="select" name="rumpun" label="Rumpun">
            <option value="">Semua rumpun</option>
            @foreach ($fields as $field)
                <option value="{{ $field }}" @selected(($filters['rumpun'] ?? '') === $field)>{{ $field }}</option>
            @endforeach
        </x-field>
        <x-button>Cari</x-button>
    </form>

    <p class="mb-4 text-muted" role="status">{{ $careers->count() }} jurusan ditemukan, diurutkan menurut abjad.</p>

    <ul id="daftar-jurusan" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($careers as $career)
            <li class="flex flex-col rounded-xl border border-line bg-card p-5">
                <h2 class="text-lg font-semibold"><a href="{{ route('careers.show', $career) }}" class="underline-offset-4 hover:underline">{{ $career->name }}</a></h2>
                <p class="text-sm text-muted">{{ $career->field }} · kode minat {{ $career->riasec_codes }}</p>
                @if ($studentCodes && $career->sharedCodesWith($studentCodes))
                    <p class="mt-2 text-sm font-medium text-accent">Memiliki minat yang sama denganmu: {{ implode(', ', $career->sharedCodesWith($studentCodes)) }}</p>
                @endif
                <p class="mt-2 flex-1">{{ $career->summary }}</p>
                <div class="mt-3">@include('careers._source')</div>
            </li>
        @endforeach
    </ul>
</x-layouts.app>

<x-layouts.app title="Informasi Karier">
    <x-page-header eyebrow="Informasi karier" title="Jelajahi jurusan dan karier"
        description="Setiap informasi mencantumkan sumber dan tanggal pembaruan. Data seperti biaya, daya tampung, dan jalur masuk selalu cek ulang ke situs resmi kampus." readTarget="#daftar-jurusan">
        <x-button :href="route('careers.compare')" variant="soft" icon="columns">Bandingkan jurusan</x-button>
        @if (auth()->user()->isCounselor())
            <x-button :href="route('careers.create')" icon="plus">Tambah jurusan</x-button>
        @endif
    </x-page-header>

    <form method="GET" action="{{ route('careers.index') }}" role="search" aria-label="Cari jurusan"
        class="mb-6 grid gap-4 rounded-2xl border border-line bg-card p-5 shadow-sm md:grid-cols-[2fr_1fr_auto] md:items-end">
        <x-field name="q" label="Kata kunci" :value="$filters['q'] ?? ''" placeholder="Contoh: kesehatan, desain, data" />
        <x-field type="select" name="rumpun" label="Rumpun">
            <option value="">Semua rumpun</option>
            @foreach ($fields as $field)
                <option value="{{ $field }}" @selected(($filters['rumpun'] ?? '') === $field)>{{ $field }}</option>
            @endforeach
        </x-field>
        <x-button icon="search">Cari</x-button>
    </form>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <p class="font-semibold" role="status">{{ $careers->count() }} jurusan ditemukan <span class="font-normal text-muted">· diurutkan menurut abjad</span></p>
        @if (($filters['q'] ?? null) || ($filters['rumpun'] ?? null))
            <a href="{{ route('careers.index') }}" class="inline-flex items-center gap-1 text-sm font-bold text-brand-strong underline underline-offset-4"><x-icon name="x" class="size-4" /> Hapus filter</a>
        @endif
    </div>

    @if ($careers->isEmpty())
        <x-empty-state icon="search" title="Tidak ada jurusan yang cocok">Coba kata kunci lain atau pilih semua rumpun.</x-empty-state>
    @else
        <ul id="daftar-jurusan" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($careers as $career)
                @php($shared = $career->sharedCodesWith($studentCodes))
                <li class="group relative flex flex-col rounded-2xl border border-line bg-card p-6 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-brand hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="grid size-12 place-items-center rounded-xl bg-brand-soft text-brand"><x-icon name="graduation" class="size-6" /></span>
                        <x-badge>{{ $career->field }}</x-badge>
                    </div>
                    <h2 class="mt-4 text-lg font-bold">
                        <a href="{{ route('careers.show', $career) }}" class="after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none focus-visible:after:outline-3 focus-visible:after:outline-offset-2 focus-visible:after:outline-focus">{{ $career->name }}</a>
                    </h2>
                    @if ($shared)
                        <p class="mt-1 inline-flex items-center gap-1 text-sm font-bold text-accent"><x-icon name="sparkles" class="size-4" /> Sejalan dengan minatmu: {{ implode(', ', $shared) }}</p>
                    @endif
                    <p class="mt-2 flex-1 text-muted">{{ $career->summary }}</p>
                    <div class="mt-4 border-t border-line pt-3">@include('careers._source')</div>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

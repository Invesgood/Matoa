@php
    $createdAt = $servicePlan->created_at;
    $schoolYearStart = $createdAt->month >= 7 ? $createdAt->year : $createdAt->year - 1;
@endphp

<x-layouts.app :title="$servicePlan->topic">
    {{-- Screen only: navigation, actions and labels. The printout is a formal RPL document instead. --}}
    <div class="no-print">
        <a href="{{ route('service-plans.index') }}" class="mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> Semua RPL</a>

        <x-page-header eyebrow="RPL bidang karier" :title="$servicePlan->topic" readTarget="#isi-rpl">
            <x-button :href="route('service-plans.edit', $servicePlan)" variant="secondary" icon="pencil">Sunting</x-button>
            <x-button type="button" variant="secondary" icon="printer" onclick="window.print()">Cetak</x-button>
            <form method="POST" action="{{ route('service-plans.destroy', $servicePlan) }}" onsubmit="return confirm('Hapus RPL ini?')">
                @csrf
                @method('DELETE')
                <x-button variant="danger" icon="trash">Hapus</x-button>
            </form>
        </x-page-header>

        <div class="mb-6 flex flex-wrap gap-2">
            @if ($servicePlan->school_name)
                <x-badge tone="brand">{{ $servicePlan->school_name }}</x-badge>
            @endif
            <x-badge tone="brand">{{ $servicePlan->serviceTypeLabel() }}</x-badge>
            <x-badge>Kelas {{ $servicePlan->class_level }}</x-badge>
            <x-badge>{{ $servicePlan->duration_minutes }} menit</x-badge>
            <x-badge>{{ $servicePlan->method }}</x-badge>
        </div>

        <p class="mb-6 flex items-start gap-3 rounded-2xl border border-accent/30 bg-accent-soft px-5 py-4">
            <x-icon name="info" class="mt-0.5 text-accent" />
            Draf ini disusun dengan bantuan AI. Periksa kesesuaian isi, waktu, dan kebutuhan siswa sebelum digunakan.
        </p>
    </div>

    <article id="isi-rpl" class="rpl-document prose-matoa rounded-2xl border border-line bg-card p-6 shadow-sm sm:p-10 print:rounded-none print:border-0 print:bg-transparent print:p-0 print:shadow-none">
        {{-- Print only: document heading (kop). --}}
        <header class="mb-8 hidden border-b-[3px] border-double border-black pb-3 text-center print:block" data-no-read>
            <p class="m-0! font-bold uppercase">Rencana Pelaksanaan Layanan (RPL)</p>
            <p class="m-0! font-bold uppercase">Bimbingan dan Konseling Bidang Karier</p>
            @if ($servicePlan->school_name)
                <p class="m-0! font-bold uppercase">{{ $servicePlan->school_name }}</p>
            @endif
            <p class="m-0!">Tahun Pelajaran {{ $schoolYearStart }}/{{ $schoolYearStart + 1 }}</p>
        </header>

        {!! Str::markdown($servicePlan->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}

        {{-- Print only: signatures. --}}
        <footer class="rpl-signatures mt-12 hidden grid-cols-2 gap-8 text-center print:grid" data-no-read>
            <div>
                <p class="m-0!">Mengetahui,</p>
                <p class="m-0!">Kepala Sekolah</p>
                <div class="h-24"></div>
                <p class="m-0! font-bold">(....................................................)</p>
                <p class="m-0!">NIP. ..............................................</p>
            </div>
            <div>
                <p class="m-0!">.................., {{ $createdAt->translatedFormat('j F Y') }}</p>
                <p class="m-0!">Guru Bimbingan dan Konseling</p>
                <div class="h-24"></div>
                <p class="m-0! font-bold underline">{{ $servicePlan->user->name }}</p>
                <p class="m-0!">NIP. ..............................................</p>
            </div>
        </footer>
    </article>
</x-layouts.app>

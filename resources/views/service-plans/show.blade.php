<x-layouts.app :title="$servicePlan->topic">
    <a href="{{ route('service-plans.index') }}" class="no-print mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> Semua RPL</a>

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
        <x-badge tone="brand">{{ $servicePlan->serviceTypeLabel() }}</x-badge>
        <x-badge>{{ $servicePlan->class_level }}</x-badge>
        <x-badge>{{ $servicePlan->duration_minutes }} menit</x-badge>
        <x-badge>{{ $servicePlan->method }}</x-badge>
    </div>

    <p class="no-print mb-6 flex items-start gap-3 rounded-2xl border border-accent/30 bg-accent-soft px-5 py-4">
        <x-icon name="info" class="mt-0.5 text-accent" />
        Draf ini disusun dengan bantuan AI. Periksa kesesuaian isi, waktu, dan kebutuhan siswa sebelum digunakan.
    </p>

    <article id="isi-rpl" class="prose-matoa rounded-2xl border border-line bg-card p-6 shadow-sm sm:p-10">
        {!! Str::markdown($servicePlan->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
    </article>
</x-layouts.app>

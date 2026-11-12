<x-layouts.app :title="$servicePlan->topic">
    <x-page-header :title="$servicePlan->topic"
        :description="$servicePlan->serviceTypeLabel().' · '.$servicePlan->class_level.' · '.$servicePlan->duration_minutes.' menit · '.$servicePlan->method"
        readTarget="#isi-rpl">
        <x-button :href="route('service-plans.edit', $servicePlan)" variant="secondary">Sunting</x-button>
        <x-button type="button" variant="secondary" onclick="window.print()">Cetak</x-button>
        <form method="POST" action="{{ route('service-plans.destroy', $servicePlan) }}" onsubmit="return confirm('Hapus RPL ini?')">
            @csrf
            @method('DELETE')
            <x-button variant="danger">Hapus</x-button>
        </form>
    </x-page-header>

    <p class="no-print mb-4 rounded-lg border border-line bg-brand-soft px-4 py-3">Draf ini disusun dengan bantuan AI. Periksa kesesuaian isi, waktu, dan kebutuhan siswa sebelum digunakan.</p>

    <article id="isi-rpl" class="prose-caris rounded-xl border border-line bg-card p-6">
        {!! Str::markdown($servicePlan->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
    </article>
</x-layouts.app>

<x-layouts.app title="Sunting RPL">
    <a href="{{ route('service-plans.show', $servicePlan) }}" class="mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> Kembali ke RPL</a>
    <x-page-header eyebrow="RPL bidang karier" title="Sunting RPL" description="Gunakan format Markdown: # untuk judul, ## untuk subjudul, dan tanda - untuk daftar." />
    <x-error-summary />
    <x-card>
        <form method="POST" action="{{ route('service-plans.update', $servicePlan) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <x-field name="topic" label="Topik layanan" :value="$servicePlan->topic" required />
            <x-field type="textarea" name="content" label="Isi RPL" :value="$servicePlan->content" rows="24" class="font-mono text-sm leading-relaxed" required />
            <div class="flex flex-wrap gap-2">
                <x-button icon="check">Simpan</x-button>
                <x-button :href="route('service-plans.show', $servicePlan)" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>

<x-layouts.app title="Sunting RPL">
    <x-page-header title="Sunting RPL" description="Isi menggunakan format Markdown: # untuk judul, ## untuk subjudul, dan tanda - untuk daftar." />
    <x-error-summary />
    <x-card>
        <form method="POST" action="{{ route('service-plans.update', $servicePlan) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <x-field name="topic" label="Topik layanan" :value="$servicePlan->topic" required />
            <x-field type="textarea" name="content" label="Isi RPL" :value="$servicePlan->content" rows="24" class="font-mono text-sm" required />
            <div class="flex gap-2">
                <x-button>Simpan</x-button>
                <x-button :href="route('service-plans.show', $servicePlan)" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>

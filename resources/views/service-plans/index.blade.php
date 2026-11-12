<x-layouts.app title="Penyusunan RPL">
    <x-page-header eyebrow="RPL bidang karier" title="Bantuan penyusunan RPL"
        description="Buat draf Rencana Pelaksanaan Layanan dengan bantuan AI, lalu tinjau dan sesuaikan dengan kondisi sekolah Anda.">
        <x-button :href="route('service-plans.create')" icon="plus">Buat draf RPL</x-button>
    </x-page-header>

    @if ($servicePlans->isEmpty())
        <x-empty-state icon="file-text" title="Belum ada RPL">
            Isi topik, kelas, dan waktu, lalu Matoa menyusun draf lengkapnya dalam hitungan detik.
            <x-slot:action><x-button :href="route('service-plans.create')" icon="plus">Buat draf pertama</x-button></x-slot:action>
        </x-empty-state>
    @else
        <ul class="grid gap-5 md:grid-cols-2">
            @foreach ($servicePlans as $servicePlan)
                <li>
                    <x-feature-card icon="file-text" :title="$servicePlan->topic" :href="route('service-plans.show', $servicePlan)" class="h-full">
                        <div class="flex flex-wrap gap-2">
                            <x-badge tone="brand">{{ $servicePlan->serviceTypeLabel() }}</x-badge>
                            <x-badge>{{ $servicePlan->class_level }}</x-badge>
                            <x-badge>{{ $servicePlan->duration_minutes }} menit</x-badge>
                        </div>
                        <p class="mt-3 text-sm">Diperbarui {{ $servicePlan->updated_at->translatedFormat('d F Y') }}</p>
                    </x-feature-card>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

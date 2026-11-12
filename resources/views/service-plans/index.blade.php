<x-layouts.app title="Penyusunan RPL">
    <x-page-header title="Bantuan penyusunan RPL bidang karier"
        description="Buat draf Rencana Pelaksanaan Layanan dengan bantuan AI, lalu tinjau dan sesuaikan dengan kondisi sekolah Anda.">
        <x-button :href="route('service-plans.create')">Buat draf RPL</x-button>
    </x-page-header>

    @if ($servicePlans->isEmpty())
        <x-card><p class="text-muted">Belum ada RPL. Mulai dengan membuat draf pertama.</p></x-card>
    @else
        <ul class="space-y-3">
            @foreach ($servicePlans as $servicePlan)
                <li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-card p-5">
                    <div>
                        <h2 class="font-semibold"><a href="{{ route('service-plans.show', $servicePlan) }}" class="underline-offset-4 hover:underline">{{ $servicePlan->topic }}</a></h2>
                        <p class="text-sm text-muted">{{ $servicePlan->serviceTypeLabel() }} · {{ $servicePlan->class_level }} · {{ $servicePlan->duration_minutes }} menit · diperbarui {{ $servicePlan->updated_at->translatedFormat('d F Y') }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

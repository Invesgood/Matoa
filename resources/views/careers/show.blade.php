<x-layouts.app :title="$career->name">
    <x-page-header :title="$career->name" :description="$career->summary">
        <x-button :href="route('careers.compare', ['karier' => [$career->id]])" variant="secondary">Bandingkan dengan jurusan lain</x-button>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        <x-card>
            <dl class="space-y-5">
                <div><dt class="font-semibold">Rumpun</dt><dd class="text-muted">{{ $career->field }}</dd></div>
                <div><dt class="font-semibold">Yang dipelajari</dt><dd class="text-muted">{{ $career->study_topics }}</dd></div>
                <div><dt class="font-semibold">Mata pelajaran pendukung</dt><dd class="text-muted">{{ $career->supporting_subjects }}</dd></div>
                <div><dt class="font-semibold">Prospek karier</dt><dd class="text-muted">{{ $career->career_prospects }}</dd></div>
                <div><dt class="font-semibold">Keterampilan yang dibutuhkan</dt><dd class="text-muted">{{ $career->skills_needed }}</dd></div>
                <div><dt class="font-semibold">Kode minat (RIASEC)</dt><dd class="text-muted">{{ $career->riasec_codes }}: {{ implode(', ', $codeLabels) }}</dd></div>
            </dl>
            <div class="mt-6 border-t border-line pt-4">@include('careers._source')</div>
        </x-card>

        <x-card aria-labelledby="refleksi-heading">
            <h2 id="refleksi-heading" class="text-lg font-semibold">Pertanyaan refleksi</h2>
            @if ($studentCodes)
                <p class="mt-2 text-muted">
                    @if ($career->sharedCodesWith($studentCodes))
                        Jurusan ini memiliki minat yang sama dengan hasil asesmenmu ({{ implode(', ', $career->sharedCodesWith($studentCodes)) }}).
                    @else
                        Jurusan ini tidak memiliki kode minat yang sama dengan hasil asesmenmu. Itu tidak berarti kamu tidak bisa memilihnya.
                    @endif
                </p>
            @endif
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li>Bagian mana dari jurusan ini yang paling menarik bagimu?</li>
                <li>Mata pelajaran pendukungnya, apakah kamu menikmatinya?</li>
                <li>Apa yang masih ingin kamu ketahui?</li>
            </ul>
            @if (auth()->user()->isStudent())
                <div class="mt-4 flex flex-col gap-2">
                    <x-button :href="route('consultation.index')" variant="secondary">Tanya CARIS AI</x-button>
                    <x-button :href="route('referrals.create', ['sumber' => 'manual', 'topik' => 'Diskusi jurusan '.$career->name])" variant="secondary">Diskusikan dengan guru BK</x-button>
                </div>
            @endif
        </x-card>
    </div>
</x-layouts.app>

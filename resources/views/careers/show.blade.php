<x-layouts.app :title="$career->name">
    <a href="{{ route('careers.index') }}" class="mb-4 inline-flex items-center gap-1.5 font-semibold text-muted hover:text-brand" data-no-read><x-icon name="arrow-left" class="size-4" /> Semua jurusan</a>

    <x-page-header :eyebrow="$career->field" :title="$career->name" :description="$career->summary">
        <x-button :href="route('careers.compare', ['karier' => [$career->id]])" variant="soft" icon="columns">Bandingkan</x-button>
        @if (auth()->user()->isCounselor())
            <x-button :href="route('careers.edit', $career)" variant="secondary" icon="pencil">Sunting</x-button>
            <form method="POST" action="{{ route('careers.destroy', $career) }}" onsubmit="return confirm(@js('Hapus jurusan '.$career->name.'? Siswa tidak akan bisa melihatnya lagi.'))">
                @csrf
                @method('DELETE')
                <x-button variant="danger" icon="trash">Hapus</x-button>
            </form>
        @endif
    </x-page-header>

    <div class="grid gap-6 xl:grid-cols-[2fr_1fr]">
        <x-card>
            <dl class="divide-y divide-line">
                @foreach ([
                    ['book', 'Yang dipelajari', $career->study_topics],
                    ['clipboard-check', 'Mata pelajaran pendukung', $career->supporting_subjects],
                    ['compass', 'Prospek karier', $career->career_prospects],
                    ['sparkles', 'Keterampilan yang dibutuhkan', $career->skills_needed],
                    ['heart', 'Kode minat (RIASEC)', $career->riasec_codes.': '.implode(', ', $codeLabels)],
                ] as [$icon, $label, $value])
                    <div class="flex gap-4 py-4 first:pt-0 last:pb-0">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-soft text-brand"><x-icon :name="$icon" /></span>
                        <div>
                            <dt class="font-bold">{{ $label }}</dt>
                            <dd class="mt-0.5 text-muted">{{ $value }}</dd>
                        </div>
                    </div>
                @endforeach
            </dl>
            <div class="mt-6 rounded-xl bg-page p-4">@include('careers._source')</div>
        </x-card>

        <div class="space-y-6">
            @if ($studentCodes)
                @php($shared = $career->sharedCodesWith($studentCodes))
                <div @class(['rounded-2xl border p-5', 'border-accent/30 bg-accent-soft' => $shared, 'border-line bg-card' => ! $shared])>
                    <p class="font-bold">{{ $shared ? 'Sejalan dengan minatmu' : 'Berbeda dari minat terkuatmu' }}</p>
                    <p class="mt-1">
                        @if ($shared)
                            Jurusan ini memiliki minat yang sama dengan hasil asesmenmu ({{ implode(', ', $shared) }}).
                        @else
                            Jurusan ini tidak memiliki kode minat yang sama dengan hasil asesmenmu. Itu tidak berarti kamu tidak bisa memilihnya.
                        @endif
                    </p>
                </div>
            @endif

            <x-card aria-labelledby="refleksi-heading">
                <h2 id="refleksi-heading" class="text-lg font-bold">Pertanyaan refleksi</h2>
                <ul class="mt-3 space-y-2">
                    @foreach (['Bagian mana dari jurusan ini yang paling menarik bagimu?', 'Mata pelajaran pendukungnya, apakah kamu menikmatinya?', 'Apa yang masih ingin kamu ketahui?'] as $question)
                        <li class="flex gap-2"><x-icon name="arrow-right" class="mt-1 size-4 text-brand" />{{ $question }}</li>
                    @endforeach
                </ul>
                @if (auth()->user()->isStudent())
                    <div class="mt-5 flex flex-col gap-2">
                        <x-button :href="route('consultation.index')" variant="soft" icon="message">Tanya Nexa</x-button>
                        <x-button :href="route('referrals.create', ['sumber' => 'manual', 'topik' => 'Diskusi jurusan '.$career->name])" variant="secondary" icon="users">Diskusikan dengan guru BK</x-button>
                    </div>
                @endif
            </x-card>
        </div>
    </div>
</x-layouts.app>

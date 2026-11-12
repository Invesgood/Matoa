<x-layouts.app title="Panduan Fitur Suara">
    <x-page-header eyebrow="Aksesibilitas" title="Panduan fitur suara"
        description="Matoa dirancang agar dapat digunakan oleh siswa tunanetra dan siswa dengan hambatan penglihatan, baik dengan pembaca layar maupun dengan fitur suara bawaan." />

    <div class="grid gap-5 lg:grid-cols-2">
        <x-card aria-labelledby="mulai-heading">
            <div class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-xl bg-brand-soft text-brand"><x-icon name="sparkles" /></span>
                <h2 id="mulai-heading" class="text-xl font-bold">Memulai</h2>
            </div>
            <ol class="mt-4 space-y-3">
                @foreach ([
                    'Gunakan Google Chrome atau Microsoft Edge terbaru agar fitur suara berfungsi penuh.',
                    'Buka "Tampilan & suara" di bagian paling atas, lalu aktifkan "Bacakan otomatis". Judul halaman, pesan penting, dan jawaban Matoa akan dibacakan.',
                    'Izinkan akses mikrofon saat browser meminta, agar kamu bisa berbicara kepada Matoa.',
                    'Tautan pertama di setiap halaman adalah "Lewati ke konten utama" untuk langsung menuju isi halaman.',
                ] as $step)
                    <li class="flex gap-3">
                        <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand text-sm font-bold text-brand-ink" aria-hidden="true">{{ $loop->iteration }}</span>
                        <span><span class="sr-only">Langkah {{ $loop->iteration }}: </span>{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </x-card>

        <x-card aria-labelledby="pintasan-heading">
            <div class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-xl bg-brand-soft text-brand"><x-icon name="keyboard" /></span>
                <h2 id="pintasan-heading" class="text-xl font-bold">Pintasan keyboard</h2>
            </div>
            <dl class="mt-4 divide-y divide-line">
                @foreach ([
                    ['Alt + Shift + B', 'Bacakan halaman (atau teks yang sedang dipilih)'],
                    ['Alt + Shift + S', 'Hentikan suara'],
                    ['Esc', 'Hentikan suara atau tutup panel'],
                    ['Alt + Shift + V', 'Ucapkan perintah suara'],
                    ['Enter', 'Kirim pertanyaan di Konsultasi AI (Shift + Enter untuk baris baru)'],
                ] as [$keys, $action])
                    <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                        <dt><kbd class="rounded-lg border border-line bg-page px-2 py-1 font-mono text-sm font-bold">{{ $keys }}</kbd></dt>
                        <dd class="text-muted">{{ $action }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-card>

        <x-card aria-labelledby="perintah-heading">
            <div class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-xl bg-accent-soft text-accent"><x-icon name="mic" /></span>
                <h2 id="perintah-heading" class="text-xl font-bold">Perintah suara</h2>
            </div>
            <p class="mt-3 text-muted">Tekan <strong class="text-ink">Perintah suara</strong> atau Alt + Shift + V, lalu ucapkan:</p>
            <ul class="mt-3 space-y-2">
                @foreach ([
                    '"Bacakan halaman", "berhenti", "bantuan"',
                    '"Dasbor", "asesmen", "konsultasi", "informasi karier", "bandingkan jurusan", "rujukan guru BK"',
                    '"Perbesar teks", "perkecil teks", "kontras tinggi"',
                    'Di Konsultasi AI: "tanya ..." diikuti pertanyaanmu, atau "ulangi jawaban terakhir"',
                    'Di Asesmen: "mulai isi dengan suara", lalu "kirim" setelah selesai',
                ] as $command)
                    <li class="flex gap-2"><x-icon name="check" class="mt-1 size-4 text-brand" />{{ $command }}</li>
                @endforeach
            </ul>
        </x-card>

        <x-card aria-labelledby="sr-heading">
            <div class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-xl bg-brand-soft text-brand"><x-icon name="accessibility" /></span>
                <h2 id="sr-heading" class="text-xl font-bold">Pembaca layar</h2>
            </div>
            <ul class="mt-4 space-y-2">
                @foreach ([
                    'Halaman disusun dengan judul, landmark navigasi, dan label formulir yang jelas, sehingga dapat dijelajahi dengan NVDA, JAWS, TalkBack, atau VoiceOver.',
                    'Jawaban Matoa diumumkan otomatis oleh pembaca layar melalui area percakapan.',
                    'Tampilan bisa diperbesar hingga 175% dan diubah ke mode kontras tinggi.',
                    'Jika kamu sudah memakai pembaca layar, "Bacakan otomatis" tidak wajib diaktifkan agar suaranya tidak bertumpuk.',
                ] as $point)
                    <li class="flex gap-2"><x-icon name="check" class="mt-1 size-4 text-brand" />{{ $point }}</li>
                @endforeach
            </ul>
        </x-card>
    </div>
</x-layouts.app>

<x-layouts.app title="Panduan Fitur Suara">
    <x-page-header title="Panduan fitur suara dan aksesibilitas"
        description="CARIS AI dirancang agar dapat digunakan oleh siswa tunanetra dan siswa dengan hambatan penglihatan, baik dengan pembaca layar maupun dengan fitur suara bawaan." />

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card aria-labelledby="mulai-heading">
            <h2 id="mulai-heading" class="text-xl font-semibold">Memulai</h2>
            <ol class="mt-3 list-decimal space-y-2 pl-5">
                <li>Gunakan Google Chrome atau Microsoft Edge terbaru agar fitur suara berfungsi penuh.</li>
                <li>Tekan tombol <strong>Mode suara</strong> di bagian atas halaman. Saat aktif, judul halaman, pesan penting, dan jawaban CARIS AI dibacakan otomatis.</li>
                <li>Izinkan akses mikrofon saat browser meminta, agar kamu bisa berbicara kepada CARIS AI.</li>
                <li>Tombol pertama di setiap halaman adalah <strong>Lewati ke konten utama</strong> untuk langsung menuju isi halaman.</li>
            </ol>
        </x-card>

        <x-card aria-labelledby="pintasan-heading">
            <h2 id="pintasan-heading" class="text-xl font-semibold">Pintasan keyboard</h2>
            <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2">
                <dt class="font-semibold">Alt + Shift + B</dt><dd>Bacakan halaman (atau teks yang sedang dipilih)</dd>
                <dt class="font-semibold">Alt + Shift + S</dt><dd>Hentikan suara</dd>
                <dt class="font-semibold">Esc</dt><dd>Hentikan suara</dd>
                <dt class="font-semibold">Alt + Shift + V</dt><dd>Ucapkan perintah suara</dd>
                <dt class="font-semibold">Enter</dt><dd>Kirim pertanyaan di halaman Konsultasi AI (Shift + Enter untuk baris baru)</dd>
            </dl>
        </x-card>

        <x-card aria-labelledby="perintah-heading">
            <h2 id="perintah-heading" class="text-xl font-semibold">Perintah suara</h2>
            <p class="mt-2 text-muted">Tekan <strong>Perintah suara</strong> atau Alt + Shift + V, lalu ucapkan salah satu perintah berikut:</p>
            <ul class="mt-3 list-disc space-y-1 pl-5">
                <li>"Bacakan halaman", "berhenti", "bantuan"</li>
                <li>"Dasbor", "asesmen", "konsultasi", "informasi karier", "bandingkan jurusan", "rujukan guru BK"</li>
                <li>"Perbesar teks", "perkecil teks", "kontras tinggi"</li>
                <li>Di halaman Konsultasi AI: "tanya ..." diikuti pertanyaanmu, atau "ulangi jawaban terakhir"</li>
                <li>Di halaman Asesmen: "mulai isi dengan suara", lalu "kirim" setelah selesai</li>
            </ul>
        </x-card>

        <x-card aria-labelledby="sr-heading">
            <h2 id="sr-heading" class="text-xl font-semibold">Pembaca layar</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5">
                <li>Halaman disusun dengan judul (heading), landmark navigasi, dan label formulir yang jelas, sehingga dapat dijelajahi dengan NVDA, JAWS, TalkBack, atau VoiceOver.</li>
                <li>Jawaban CARIS AI diumumkan otomatis oleh pembaca layar melalui area percakapan.</li>
                <li>Tampilan bisa diperbesar hingga 175% dan diubah ke mode kontras tinggi.</li>
                <li>Jika kamu sudah memakai pembaca layar, mode suara bawaan tidak wajib diaktifkan agar suaranya tidak bertumpuk.</li>
            </ul>
        </x-card>
    </div>
</x-layouts.app>

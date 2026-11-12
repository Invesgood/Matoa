<x-layouts.app title="Beranda">
    <div class="grid gap-10 lg:grid-cols-[3fr_2fr] lg:items-center">
        <div>
            <p class="font-semibold text-accent">Layanan BK Bidang Karier</p>
            <h1 class="mt-2 text-4xl font-semibold tracking-tight sm:text-5xl">CARIS AI: teman eksplorasi karier yang bisa didengar dan diajak bicara.</h1>
            <p class="mt-4 text-lg text-muted">
                Website berbasis AI untuk membantu siswa mengenal minat, menjelajahi jurusan, dan bertanya seputar karier.
                CARIS AI adalah pendukung, bukan penentu jurusan: hasil eksplorasimu dibahas bersama guru BK sebagai dasar tindak lanjut.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                @auth
                    <x-button :href="route('dashboard')">Buka dasbor</x-button>
                @else
                    <x-button :href="route('register')">Daftar sebagai siswa</x-button>
                    <x-button :href="route('login')" variant="secondary">Masuk</x-button>
                @endauth
                <x-button :href="route('accessibility')" variant="secondary">Panduan fitur suara</x-button>
            </div>
        </div>

        <x-card aria-labelledby="alur-heading">
            <h2 id="alur-heading" class="text-xl font-semibold">Alur penggunaan</h2>
            <ol class="mt-4 space-y-3">
                <li><strong>1. Guru BK</strong> memperkenalkan tujuan dan batasan AI.</li>
                <li><strong>2. Siswa</strong> mengikuti asesmen minat, menjelajahi informasi karier, dan bertanya kepada CARIS AI.</li>
                <li><strong>3. Siswa</strong> merefleksikan hasil eksplorasinya.</li>
                <li><strong>4. Siswa dan guru BK</strong> membahas hasil tersebut sebagai dasar tindak lanjut.</li>
            </ol>
        </x-card>
    </div>

    <section aria-labelledby="fitur-heading" class="mt-14">
        <h2 id="fitur-heading" class="text-2xl font-semibold">Fitur</h2>
        <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Pembaca layar & suara', 'Setiap halaman bisa dibacakan, dinavigasi dengan perintah suara, dan ramah pembaca layar seperti NVDA, TalkBack, dan VoiceOver.'],
                ['Asesmen minat bakat', '30 pernyataan minat model RIASEC yang bisa dijawab dengan suara.'],
                ['Bantuan penyusunan RPL', 'Guru BK dapat membuat draf Rencana Pelaksanaan Layanan bidang karier dengan bantuan AI.'],
                ['Konsultasi karier via chat AI', 'Tanya apa saja seputar jurusan dan karier, ketik atau ucapkan pertanyaanmu.'],
                ['Informasi karier bersumber', 'Setiap informasi jurusan mencantumkan sumber dan tanggal pembaruan.'],
                ['Perbandingan tanpa peringkat', 'Bandingkan hingga 3 jurusan berdampingan tanpa peringkat mutlak.'],
                ['Rujukan ke guru BK', 'Ajukan sesi konseling langsung dengan guru BK kapan pun dibutuhkan.'],
            ] as [$name, $description])
                <li class="rounded-xl border border-line bg-card p-5">
                    <h3 class="font-semibold">{{ $name }}</h3>
                    <p class="mt-1 text-muted">{{ $description }}</p>
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts.app>

<x-layouts.app title="Beranda">
    <section class="grid items-center gap-12 lg:grid-cols-[1.1fr_1fr]">
        <div>
            <x-badge tone="accent"><x-icon name="sparkles" class="size-4" /> Layanan BK bidang karier</x-badge>
            <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-balance sm:text-5xl lg:text-6xl">
                Kenali minatmu, temukan <span class="text-brand">jalan kariermu</span>.
            </h1>
            <p class="mt-5 max-w-xl text-lg text-pretty text-muted">
                Matoa membantu siswa mengenal minat, menjelajahi jurusan, dan bertanya seputar karier, dengan suara maupun teks.
                Matoa adalah teman berpikir, bukan penentu jurusan. Hasilnya kamu bahas bersama guru BK.
            </p>
            @guest
                <button type="button" data-voice-guide-start
                    class="mt-8 flex w-full max-w-xl items-center gap-4 rounded-2xl bg-accent px-6 py-5 text-left text-white shadow-md transition hover:brightness-110 high-contrast:text-black">
                    <span class="grid size-14 shrink-0 place-items-center rounded-full bg-white/20" aria-hidden="true"><x-icon name="volume" class="size-7" /></span>
                    <span>
                        <span class="block text-xl font-extrabold">Aktifkan mode suara</span>
                        <span class="block text-white/90 high-contrast:text-black">Untuk pengguna tunanetra: Matoa akan membimbing Anda dengan suara.</span>
                    </span>
                </button>
            @endguest
            <div class="mt-6 flex flex-wrap gap-3">
                @auth
                    <x-button :href="route('dashboard')" size="lg" icon="arrow-right">Buka dasbor</x-button>
                @else
                    <x-button :href="route('register')" size="lg">Mulai sekarang, gratis</x-button>
                    <x-button :href="route('login')" variant="secondary" size="lg">Saya sudah punya akun</x-button>
                @endauth
            </div>
            <p class="mt-6 text-muted">
                <x-icon name="accessibility" class="mr-1 inline size-5 align-text-bottom text-brand" />
                Ramah tunanetra: bisa dibacakan dan dikendalikan dengan suara.
                <a href="{{ route('accessibility') }}" class="font-semibold whitespace-nowrap text-brand underline underline-offset-4">Lihat panduan</a>
            </p>
        </div>

        {{-- Decorative preview of the chat experience. --}}
        <div class="relative" aria-hidden="true" data-no-read>
            <div class="absolute -inset-4 -z-10 rounded-[2rem] bg-linear-to-br from-brand-soft via-page to-accent-soft"></div>
            <div class="rounded-3xl border border-line bg-card p-5 shadow-md">
                <div class="flex items-center gap-3 border-b border-line pb-4">
                    <span class="grid size-10 place-items-center rounded-full bg-brand text-brand-ink"><x-icon name="sparkles" /></span>
                    <div>
                        <p class="font-bold">Matoa</p>
                        <p class="text-sm text-success">Siap membantu</p>
                    </div>
                </div>
                <div class="space-y-3 py-4">
                    <p class="ml-auto w-fit max-w-[85%] rounded-2xl rounded-br-md bg-brand px-4 py-3 text-brand-ink">Aku suka biologi tapi juga suka menggambar. Jurusan apa yang cocok?</p>
                    <p class="w-fit max-w-[85%] rounded-2xl rounded-bl-md bg-page px-4 py-3">Menarik! Ada beberapa pilihan yang bisa kamu jelajahi, misalnya ilustrasi sains, arsitektur lanskap, atau desain produk kesehatan. Mana yang paling membuatmu penasaran?</p>
                </div>
                <div class="flex items-center gap-2 rounded-2xl border border-line p-2">
                    <span class="flex-1 px-2 text-muted">Ketik atau ucapkan pertanyaan...</span>
                    <span class="grid size-10 place-items-center rounded-xl bg-accent-soft text-accent"><x-icon name="mic" /></span>
                    <span class="grid size-10 place-items-center rounded-xl bg-brand text-brand-ink"><x-icon name="send" /></span>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="fitur-heading" class="mt-24">
        <div class="max-w-2xl">
            <h2 id="fitur-heading" class="text-3xl font-extrabold tracking-tight">Semua yang kamu butuhkan untuk eksplorasi karier</h2>
            <p class="mt-2 text-lg text-muted">Dirancang bersama alur layanan BK di sekolah.</p>
        </div>
        <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['accessibility', 'Pembaca layar & suara', 'Setiap halaman bisa dibacakan, dinavigasi dengan perintah suara, dan ramah NVDA, TalkBack, serta VoiceOver.', 'accent'],
                ['clipboard-check', 'Asesmen minat bakat', '30 pernyataan singkat model RIASEC yang bisa dijawab dengan suara.', 'brand'],
                ['message', 'Konsultasi karier via chat AI', 'Tanya apa saja seputar jurusan dan karier. Ketik atau ucapkan pertanyaanmu.', 'brand'],
                ['book', 'Informasi karier bersumber', 'Setiap informasi jurusan mencantumkan sumber dan tanggal pembaruan.', 'brand'],
                ['columns', 'Perbandingan tanpa peringkat', 'Lihat hingga 3 jurusan berdampingan tanpa skor atau peringkat mutlak.', 'brand'],
                ['users', 'Rujukan ke guru BK', 'Ajukan sesi konseling langsung dengan guru BK kapan pun kamu butuh.', 'brand'],
                ['file-text', 'Bantuan penyusunan RPL', 'Guru BK dapat membuat draf Rencana Pelaksanaan Layanan bidang karier dengan bantuan AI.', 'accent'],
            ] as [$icon, $name, $description, $tone])
                <li><x-feature-card :icon="$icon" :title="$name" :tone="$tone" class="h-full">{{ $description }}</x-feature-card></li>
            @endforeach
        </ul>
    </section>

    <section aria-labelledby="alur-heading" class="mt-24 rounded-3xl bg-brand-strong px-6 py-12 text-white sm:px-12">
        <h2 id="alur-heading" class="text-3xl font-extrabold tracking-tight">Alur penggunaan</h2>
        <ol class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Kenalan', 'Guru BK memperkenalkan tujuan dan batasan AI.'],
                ['Eksplorasi', 'Siswa mengikuti asesmen, membaca informasi karier, dan bertanya kepada Matoa.'],
                ['Refleksi', 'Siswa merefleksikan hasil eksplorasinya.'],
                ['Diskusi', 'Siswa dan guru BK membahas hasilnya sebagai dasar tindak lanjut.'],
            ] as [$step, $description])
                <li>
                    <span class="grid size-10 place-items-center rounded-full bg-white font-extrabold text-brand-strong" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3 class="mt-3 text-lg font-bold"><span class="sr-only">Langkah {{ $loop->iteration }}: </span>{{ $step }}</h3>
                    <p class="mt-1 text-white/85">{{ $description }}</p>
                </li>
            @endforeach
        </ol>
    </section>
</x-layouts.app>

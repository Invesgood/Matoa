<x-layouts.app title="Beranda" :hero="true">
    {{-- Poster-style hero on cream: mixed serif headline top-left, a periwinkle panel whose right
         side rises with a slanted edge, the chat preview as the centrepiece, and a "featured"
         card for voice mode in the raised part. No photos: everything is drawn with HTML/SVG. --}}
    <section aria-labelledby="hero-title" class="relative overflow-x-clip lg:min-h-[38rem] lg:overflow-x-visible">
        {{-- Panel shape (desktop): lower block + raised right tab + slanted connector. --}}
        <div class="pointer-events-none absolute inset-0 hidden lg:block" aria-hidden="true">
            <div class="absolute inset-x-0 top-40 bottom-0 rounded-[2.5rem] bg-brand"></div>
            <div class="absolute top-0 right-0 bottom-0 w-[30%] rounded-[2.5rem] bg-brand"></div>
            <div class="absolute top-0 right-[calc(30%-2.5rem)] h-[calc(10rem+2.5rem)] w-48 bg-brand [clip-path:polygon(0_80%,62%_0,100%_0,100%_100%,0_100%)]"></div>
        </div>

        <div class="relative grid gap-8 lg:grid-cols-[1fr_1.15fr_0.9fr] lg:gap-6">
            {{-- Left: headline on cream, then the panel copy. --}}
            <div class="flex flex-col">
                <h1 id="hero-title" class="relative z-20 text-5xl leading-[1.05] text-brand sm:text-6xl lg:h-40 lg:text-[3.25rem] lg:whitespace-nowrap">
                    <span class="font-black">Kenali</span> <span class="font-semibold italic">Minatmu,</span><br>
                    <span class="font-black">Temukan</span> <span class="font-semibold italic">Jalanmu</span>
                </h1>

                <div class="mt-6 rounded-[2.5rem] bg-brand p-8 text-brand-ink lg:mt-0 lg:flex lg:flex-1 lg:flex-col lg:rounded-none lg:bg-transparent lg:px-8 lg:pt-12 lg:pb-10">
                    <h2 class="font-display text-4xl leading-tight font-black">Teman Berpikir<br>Kariermu</h2>
                    <p class="mt-4 text-lg text-white/90">mengenal minat, menjelajahi jurusan, dan bertanya soal karier, lalu membahasnya bersama guru BK.</p>
                    <div class="mt-6 flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center gap-2 rounded-full border-2 border-white px-5 font-bold text-white hover:bg-white hover:text-brand">
                                Buka dasbor <x-icon name="arrow-right" class="size-4" />
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center gap-2 rounded-full border-2 border-white px-5 font-bold text-white hover:bg-white hover:text-brand">
                                Mulai sekarang <x-icon name="arrow-right" class="size-4" />
                            </a>
                            <a href="{{ route('login') }}" class="font-semibold text-white underline underline-offset-4">Saya sudah punya akun</a>
                        @endauth
                    </div>
                    <ul class="mt-8 flex gap-3 lg:mt-auto lg:pt-8" aria-label="Pintasan">
                        @foreach ([
                            ['accessibility', 'Panduan suara', route('accessibility')],
                            ['clipboard-check', 'Fitur Nexa', '#fitur-heading'],
                            ['users', 'Alur bersama guru BK', '#alur-heading'],
                            ['user', 'Masuk', route('login')],
                        ] as [$icon, $label, $href])
                            <li>
                                <a href="{{ $href }}" title="{{ $label }}" class="grid size-11 place-items-center rounded-xl border-2 border-white/80 text-white transition hover:bg-white hover:text-brand">
                                    <x-icon :name="$icon" class="size-5" /><span class="sr-only">{{ $label }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Centre: an interactive chat demo stands in for the hero photo. Guests pick an example
                 question and see a prepared answer (no real AI before login: it would use up the AI
                 quota and has no assessment results to work with). Driven by resources/js/chat-demo.js. --}}
            <div class="relative flex items-center justify-center px-2 lg:px-0 lg:pt-6">
                <div class="relative w-full max-w-md">
                    <span class="absolute -top-4 -left-3 z-20 rotate-[-6deg] rounded-full bg-accent-soft px-4 py-2 text-sm font-bold text-ink shadow-md" aria-hidden="true">Asesmen RIASEC</span>
                    <span class="absolute -top-3 right-4 z-20 rotate-[5deg] rounded-full bg-card px-4 py-2 text-sm font-bold text-brand shadow-md" aria-hidden="true">Tanpa peringkat</span>

                    <section aria-labelledby="demo-title" data-chat-demo class="relative z-10 rotate-[-2deg] rounded-[2.25rem] bg-card p-5 text-ink shadow-2xl ring-8 ring-white/40">
                        <div class="flex items-center gap-3 border-b border-line pb-4">
                            <span class="grid size-11 place-items-center rounded-full bg-brand text-brand-ink" aria-hidden="true"><x-icon name="nexa-ai" class="size-7" /></span>
                            <div>
                                <h2 id="demo-title" class="font-display text-xl font-black text-brand">Coba Nexa</h2>
                                <p class="text-sm text-success">Contoh percakapan</p>
                            </div>
                        </div>

                        <div data-demo-log role="log" aria-live="polite" aria-label="Contoh percakapan dengan Nexa"
                            class="relative h-56 space-y-3 overflow-y-auto overscroll-contain py-4">
                            <p class="w-fit max-w-[88%] rounded-2xl rounded-bl-md bg-page px-4 py-3"><span class="sr-only">Nexa: </span>Hai! Aku Nexa. Pilih salah satu pertanyaan di bawah untuk melihat contoh jawabanku.</p>
                        </div>

                        <p class="sr-only" id="demo-questions-label">Pilih contoh pertanyaan</p>
                        <ul class="flex flex-col gap-2" aria-labelledby="demo-questions-label">
                            @foreach ([
                                ['Aku suka biologi dan menggambar, cocok jurusan apa?', 'Kombinasi yang menarik! Beberapa pilihan yang bisa kamu jelajahi: ilustrasi sains, arsitektur lanskap, atau desain produk kesehatan. Ikuti asesmen minat di Nexa supaya sarannya sesuai minatmu, lalu bahas bersama guru BK.'],
                                ['Apa bedanya Teknik Informatika dan Sistem Informasi?', 'Teknik Informatika lebih banyak belajar membangun perangkat lunak: pemrograman, algoritma, dan kecerdasan buatan. Sistem Informasi memadukan teknologi dengan kebutuhan bisnis dan organisasi. Keduanya sama-sama baik, tergantung kamu lebih suka membuat teknologinya atau menerapkannya.'],
                                ['Aku bingung pilih jurusan, mulai dari mana?', 'Wajar kok merasa bingung. Mulailah dengan mengenal minatmu lewat asesmen, baca informasi jurusan yang muncul, lalu bandingkan beberapa pilihan. Kalau masih ragu, ajukan sesi dengan guru BK. Keputusan tetap ada di tanganmu.'],
                            ] as [$question, $answer])
                                <li>
                                    <button type="button" data-demo-question data-answer="{{ $answer }}"
                                        class="w-full rounded-xl border border-line px-3 py-2 text-left text-sm font-semibold text-brand-strong transition-colors hover:border-brand hover:bg-brand-soft disabled:cursor-not-allowed disabled:opacity-50">{{ $question }}</button>
                                </li>
                            @endforeach
                        </ul>

                        @php
                            [$demoLink, $demoLabel] = match (true) {
                                auth()->user()?->isStudent() => [route('consultation.index'), 'Tanya sendiri di Konsultasi AI'],
                                auth()->check() => [route('dashboard'), 'Buka dasbor'],
                                default => [route('register'), 'Mau tanya sendiri? Daftar gratis'],
                            };
                        @endphp
                        <a href="{{ $demoLink }}"
                            class="mt-4 flex min-h-11 items-center justify-center gap-2 rounded-xl bg-brand px-4 font-bold text-brand-ink hover:bg-brand-strong">
                            {{ $demoLabel }} <x-icon name="arrow-right" class="size-4" />
                        </a>
                    </section>
                </div>
            </div>

            {{-- Right: "featured" card in the raised part of the panel. --}}
            <div class="flex flex-col rounded-[2.5rem] bg-brand p-6 lg:rounded-none lg:bg-transparent lg:p-8">
                <h2 class="text-center font-display text-3xl font-black text-white">Fitur Unggulan</h2>
                <div class="mt-5 flex flex-1 flex-col rounded-[2rem] bg-page p-4 text-center text-ink">
                    {{-- Drawn illustration: microphone with sound waves on sage. --}}
                    <div class="grid flex-1 place-items-center rounded-[1.5rem] bg-accent-soft py-8" aria-hidden="true">
                        <svg viewBox="0 0 160 120" class="h-32 w-auto" fill="none" focusable="false">
                            <path d="M28 60c0-14 6-26 16-34M132 60c0-14-6-26-16-34M14 60c0-20 9-38 23-50M146 60c0-20-9-38-23-50" class="stroke-brand" stroke-width="6" stroke-linecap="round" opacity=".55"/>
                            <rect x="62" y="10" width="36" height="62" rx="18" class="fill-brand"/>
                            <rect x="70" y="20" width="8" height="26" rx="4" fill="#fff" opacity=".6"/>
                            <path d="M48 56c0 18 14 32 32 32s32-14 32-32" class="stroke-brand-strong" stroke-width="7" stroke-linecap="round"/>
                            <path d="M80 88v18M62 108h36" class="stroke-brand-strong" stroke-width="7" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 font-display text-2xl font-black text-brand-strong">Mode Suara</h3>
                    <p class="text-sm font-semibold">Ramah tunanetra</p>
                    <div class="mt-4">
                        @guest
                            <button type="button" data-voice-guide-start
                                class="inline-flex min-h-11 items-center gap-2 rounded-full bg-accent-soft px-5 font-bold text-accent hover:bg-brand hover:text-brand-ink">
                                <x-icon name="volume" class="size-5" /> Aktifkan mode suara
                            </button>
                        @else
                            <a href="{{ route('accessibility') }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-accent-soft px-5 font-bold text-accent hover:bg-brand hover:text-brand-ink">
                                <x-icon name="accessibility" class="size-5" /> Panduan suara
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="fitur-heading" class="mt-24 scroll-mt-8">
        <div class="max-w-2xl">
            <h2 id="fitur-heading" class="font-display text-4xl font-black text-brand-strong">Semua yang kamu butuhkan untuk eksplorasi karier</h2>
            <p class="mt-3 text-lg text-ink">Dirancang bersama alur layanan BK di sekolah.</p>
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

    <section aria-labelledby="alur-heading" class="mt-24 scroll-mt-8 rounded-[2.5rem] bg-brand px-6 py-12 text-brand-ink sm:px-12">
        <h2 id="alur-heading" class="font-display text-4xl font-black">Alur penggunaan</h2>
        <ol class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Kenalan', 'Guru BK memperkenalkan tujuan dan batasan AI.'],
                ['Eksplorasi', 'Siswa mengikuti asesmen, membaca informasi karier, dan bertanya kepada Nexa.'],
                ['Refleksi', 'Siswa merefleksikan hasil eksplorasinya.'],
                ['Diskusi', 'Siswa dan guru BK membahas hasilnya sebagai dasar tindak lanjut.'],
            ] as [$step, $description])
                <li>
                    <span class="grid size-11 place-items-center rounded-full bg-accent-soft font-extrabold text-ink" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3 class="mt-3 text-lg font-bold"><span class="sr-only">Langkah {{ $loop->iteration }}: </span>{{ $step }}</h3>
                    <p class="mt-1 text-white/90">{{ $description }}</p>
                </li>
            @endforeach
        </ol>
    </section>
</x-layouts.app>

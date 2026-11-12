@props(['title' => null])

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ? $title.' · ' : '' }}CARIS AI</title>
        <script>
            // Apply saved accessibility settings before paint to avoid a flash of the default style.
            try {
                const saved = JSON.parse(localStorage.getItem('caris-a11y') ?? '{}');
                document.documentElement.style.setProperty('--font-scale', String(saved.fontScale ?? 1));
                document.documentElement.classList.toggle('high-contrast', Boolean(saved.highContrast));
            } catch (error) {}
        </script>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen font-sans antialiased">
        <a href="#main" class="sr-only z-50 rounded-md bg-brand px-4 py-2 font-semibold text-brand-ink focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
            Lewati ke konten utama
        </a>

        <div id="a11y-announcer" class="sr-only" role="status" aria-live="polite"></div>

        <section aria-label="Alat aksesibilitas" class="no-print border-b border-line bg-brand-soft" data-no-read>
            <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-2 px-4 py-2 text-sm">
                <span class="font-semibold">Aksesibilitas:</span>
                <button type="button" data-a11y-read-page data-requires-speech class="rounded-md border border-line bg-card px-3 py-1.5 font-medium hover:border-brand">
                    Bacakan halaman <span class="text-muted">(Alt+Shift+B)</span>
                </button>
                <button type="button" data-a11y-stop data-requires-speech class="rounded-md border border-line bg-card px-3 py-1.5 font-medium hover:border-brand">
                    Berhenti <span class="text-muted">(Esc)</span>
                </button>
                <button type="button" data-a11y-command data-requires-listen class="rounded-md border border-line bg-card px-3 py-1.5 font-medium hover:border-brand">
                    Perintah suara <span class="text-muted">(Alt+Shift+V)</span>
                </button>
                <button type="button" data-a11y-toggle="voiceMode" aria-pressed="false" class="rounded-md border border-line bg-card px-3 py-1.5 font-medium hover:border-brand aria-pressed:bg-brand aria-pressed:text-brand-ink">
                    Mode suara
                </button>
                <button type="button" data-a11y-font-down class="rounded-md border border-line bg-card px-3 py-1.5 font-medium hover:border-brand" aria-label="Perkecil teks">A−</button>
                <button type="button" data-a11y-font-up class="rounded-md border border-line bg-card px-3 py-1.5 font-medium hover:border-brand" aria-label="Perbesar teks">A+</button>
                <button type="button" data-a11y-toggle="highContrast" aria-pressed="false" class="rounded-md border border-line bg-card px-3 py-1.5 font-medium hover:border-brand aria-pressed:bg-brand aria-pressed:text-brand-ink">
                    Kontras tinggi
                </button>
                <label class="flex items-center gap-1" data-requires-speech>
                    <span>Kecepatan suara</span>
                    <select data-a11y-rate class="rounded-md border border-line bg-card px-2 py-1">
                        <option value="0.75">Lambat</option>
                        <option value="1">Normal</option>
                        <option value="1.25">Cepat</option>
                        <option value="1.5">Sangat cepat</option>
                    </select>
                </label>
                <span data-a11y-command-status class="text-muted" aria-live="polite"></span>
            </div>
        </section>

        <header class="no-print border-b border-line bg-card" data-no-read>
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
                <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="flex items-center gap-2 text-lg font-semibold">
                    <span aria-hidden="true" class="grid size-9 place-items-center rounded-lg bg-brand font-bold text-brand-ink">C</span>
                    CARIS AI
                </a>

                <nav aria-label="Navigasi utama">
                    <ul class="flex flex-wrap items-center gap-1 text-sm font-medium">
                        @auth
                            <x-nav-link :href="route('dashboard')" voice="dashboard" :active="request()->routeIs('dashboard')">Dasbor</x-nav-link>
                            @if (auth()->user()->isStudent())
                                <x-nav-link :href="route('assessments.index')" voice="assessments" :active="request()->routeIs('assessments.*')">Asesmen Minat</x-nav-link>
                                <x-nav-link :href="route('consultation.index')" voice="consultation" :active="request()->routeIs('consultation.*')">Konsultasi AI</x-nav-link>
                            @endif
                            <x-nav-link :href="route('careers.index')" voice="careers" :active="request()->routeIs('careers.index', 'careers.show')">Informasi Karier</x-nav-link>
                            <x-nav-link :href="route('careers.compare')" voice="compare" :active="request()->routeIs('careers.compare')">Bandingkan Jurusan</x-nav-link>
                            @if (auth()->user()->isCounselor())
                                <x-nav-link :href="route('service-plans.index')" voice="service-plans" :active="request()->routeIs('service-plans.*')">Penyusunan RPL</x-nav-link>
                            @endif
                            <x-nav-link :href="route('referrals.index')" voice="referrals" :active="request()->routeIs('referrals.*')">Rujukan Guru BK</x-nav-link>
                            <x-nav-link :href="route('accessibility')" voice="accessibility" :active="request()->routeIs('accessibility')">Panduan Suara</x-nav-link>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="rounded-md px-3 py-2 hover:bg-brand-soft">Keluar ({{ auth()->user()->name }}, {{ auth()->user()->roleLabel() }})</button>
                                </form>
                            </li>
                        @else
                            <x-nav-link :href="route('accessibility')" voice="accessibility" :active="request()->routeIs('accessibility')">Panduan Suara</x-nav-link>
                            <x-nav-link :href="route('login')" voice="login" :active="request()->routeIs('login')">Masuk</x-nav-link>
                            <li><a href="{{ route('register') }}" class="rounded-md bg-brand px-3 py-2 text-brand-ink">Daftar Siswa</a></li>
                        @endauth
                    </ul>
                </nav>
            </div>
        </header>

        <main id="main" tabindex="-1" class="mx-auto max-w-6xl px-4 py-8 focus:outline-none">
            @if (session('status'))
                <div role="status" data-flash class="mb-6 rounded-lg border border-success bg-card px-4 py-3 font-medium text-success">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="no-print border-t border-line py-6 text-center text-sm text-muted" data-no-read>
            CARIS AI adalah alat pendukung layanan BK bidang karier, bukan penentu jurusan. Diskusikan hasil eksplorasimu dengan guru BK.
        </footer>
    </body>
</html>

@props(['title' => null, 'hero' => false])

@php
    $user = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#6463b1">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <title>{{ $title ? $title.' · ' : '' }}Nexa</title>
        <script>
            // Apply saved accessibility settings before paint to avoid a flash of the default style.
            try {
                const saved = JSON.parse(localStorage.getItem('matoa-a11y') ?? '{}');
                document.documentElement.style.setProperty('--font-scale', String(saved.fontScale ?? 1));
                document.documentElement.classList.toggle('high-contrast', Boolean(saved.highContrast));
            } catch (error) {}
        </script>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body @class(['min-h-screen font-sans antialiased', 'page-hero' => $hero])>
        <a href="#main" class="sr-only z-[60] rounded-xl bg-brand px-5 py-3 font-bold text-brand-ink focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
            Lewati ke konten utama
        </a>

        <div id="a11y-announcer" class="sr-only" role="status" aria-live="polite"></div>

        {{-- Accessibility bar: always first, so screen reader and keyboard users reach it immediately. --}}
        {{-- Sticky: the toolbar, the top bar and the sidebar all stay in place while the page scrolls.
             Its height is published as --toolbar-h (resources/js/ui.js) so the bars below sit under it. --}}
        <section aria-label="Alat aksesibilitas" data-sticky-toolbar class="no-print sticky top-0 z-40 bg-brand-strong text-white high-contrast:border-b high-contrast:border-line" data-no-read>
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-2 px-4 py-2 text-sm">
                @guest
                    <button type="button" data-voice-guide-start data-requires-speech
                        class="inline-flex min-h-9 items-center gap-2 rounded-lg bg-accent-soft px-3 font-bold text-ink hover:brightness-105">
                        <x-icon name="volume" class="size-4" /> Aktifkan mode suara
                    </button>
                @endguest
                <button type="button" data-a11y-read-page data-requires-speech class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3 font-semibold hover:bg-white/15">
                    <x-icon name="volume" class="size-4" /> Bacakan halaman
                    <kbd class="hidden rounded bg-white/15 px-1.5 text-xs font-medium lg:inline">Alt+Shift+B</kbd>
                </button>
                <button type="button" data-a11y-stop data-requires-speech class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3 font-semibold hover:bg-white/15">
                    <x-icon name="stop" class="size-4" /> Berhenti
                </button>
                <button type="button" data-a11y-command data-requires-listen class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3 font-semibold hover:bg-white/15">
                    <x-icon name="mic" class="size-4" /> Perintah suara
                    <kbd class="hidden rounded bg-white/15 px-1.5 text-xs font-medium lg:inline">Alt+Shift+V</kbd>
                </button>
                <span data-a11y-command-status class="font-medium text-white/85" aria-live="polite"></span>
                <button type="button" data-disclosure="a11y-panel" aria-expanded="false" aria-controls="a11y-panel"
                    class="ml-auto inline-flex min-h-9 items-center gap-2 rounded-lg bg-white/10 px-3 font-semibold hover:bg-white/20">
                    <x-icon name="sliders" class="size-4" /> Tampilan &amp; suara
                </button>
            </div>

            <div id="a11y-panel" hidden class="max-h-[70dvh] overflow-y-auto border-t border-white/15">
                <div class="mx-auto grid max-w-7xl gap-3 px-4 py-4 sm:grid-cols-2 lg:grid-cols-[repeat(auto-fit,minmax(13rem,1fr))]">
                    {{-- Guests switch voice mode on with "Aktifkan mode suara"; signed-in users switch it here. --}}
                    @auth
                    <div class="flex flex-col items-center text-center">
                        <p class="text-xs font-bold tracking-wide text-white/70 uppercase">Mode suara</p>
                        <button type="button" data-a11y-toggle="voiceMode" aria-pressed="false"
                            class="group mt-2 inline-flex min-h-11 items-center gap-3 rounded-xl bg-white/10 px-3 font-semibold hover:bg-white/20 aria-pressed:bg-white aria-pressed:text-brand-strong">
                            <span class="relative h-6 w-11 rounded-full bg-white/30 transition-colors group-aria-pressed:bg-brand" aria-hidden="true">
                                <span class="absolute top-1 left-1 size-4 rounded-full bg-white transition-transform group-aria-pressed:translate-x-5"></span>
                            </span>
                            Mode suara: <span data-voice-mode-state>Nonaktif</span>
                        </button>
                    </div>
                    @endauth
                    <div class="flex flex-col items-center text-center">
                        <p class="text-xs font-bold tracking-wide text-white/70 uppercase">Kontras</p>
                        <button type="button" data-a11y-toggle="highContrast" aria-pressed="false"
                            class="group mt-2 inline-flex min-h-11 items-center gap-3 rounded-xl bg-white/10 px-3 font-semibold hover:bg-white/20 aria-pressed:bg-white aria-pressed:text-brand-strong">
                            <span class="relative h-6 w-11 rounded-full bg-white/30 transition-colors group-aria-pressed:bg-brand" aria-hidden="true">
                                <span class="absolute top-1 left-1 size-4 rounded-full bg-white transition-transform group-aria-pressed:translate-x-5"></span>
                            </span>
                            Kontras tinggi
                        </button>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <p class="text-xs font-bold tracking-wide text-white/70 uppercase">Ukuran teks</p>
                        <div class="mt-2 inline-flex items-center gap-1 rounded-xl bg-white/10 p-1">
                            <button type="button" data-a11y-font-down class="grid size-9 place-items-center rounded-lg font-bold hover:bg-white/20" aria-label="Perkecil teks">A−</button>
                            <span data-a11y-font-value class="w-14 text-center font-semibold">100%</span>
                            <button type="button" data-a11y-font-up class="grid size-9 place-items-center rounded-lg text-lg font-bold hover:bg-white/20" aria-label="Perbesar teks">A+</button>
                        </div>
                    </div>
                    <div data-requires-speech class="flex flex-col items-center text-center">
                        <label for="a11y-rate" class="text-xs font-bold tracking-wide text-white/70 uppercase">Kecepatan suara</label>
                        <select id="a11y-rate" data-a11y-rate class="mt-2 block min-h-11 w-40 rounded-xl border-0 bg-white px-3 text-center font-semibold text-brand-strong [text-align-last:center]">
                            <option value="0.75">Lambat</option>
                            <option value="1">Normal</option>
                            <option value="1.25">Cepat</option>
                            <option value="1.5">Sangat cepat</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>

        @auth
            <div class="lg:grid lg:min-h-[calc(100dvh-var(--toolbar-h))] lg:grid-cols-[17rem_1fr] print:block">
                {{-- Mobile top bar --}}
                <header class="no-print sticky top-[var(--toolbar-h)] z-30 flex items-center justify-between border-b border-line bg-card/95 px-4 py-3 backdrop-blur lg:hidden" data-no-read>
                    <a href="{{ route('dashboard') }}"><x-logo /></a>
                    <button type="button" data-disclosure="sidebar" aria-expanded="false" aria-controls="sidebar"
                        class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-line px-3 font-semibold">
                        <x-icon name="menu" /> Menu
                    </button>
                </header>

                <aside id="sidebar" data-toggle-class="max-lg:hidden"
                    class="no-print border-b border-line bg-card max-lg:hidden lg:sticky lg:top-[var(--toolbar-h)] lg:h-[calc(100dvh-var(--toolbar-h))] lg:border-r lg:border-b-0" data-no-read>
                    {{-- Logo and account stay in place; only the menu list scrolls if the screen is very short. --}}
                    <div class="flex h-full flex-col gap-5 p-4 short:gap-3 short:py-3">
                        <a href="{{ route('dashboard') }}" class="hidden px-2 lg:block"><x-logo /></a>

                        <nav aria-label="Navigasi utama" class="flex-1 space-y-5 lg:min-h-0 lg:overflow-y-auto short:space-y-3">
                            <div>
                                <p class="px-3 text-xs font-bold tracking-wider text-muted uppercase">Eksplorasi</p>
                                <ul class="mt-2 space-y-1">
                                    <x-nav-link :href="route('dashboard')" icon="home" voice="dashboard" voice-key="0" :active="request()->routeIs('dashboard')">Dasbor</x-nav-link>
                                    @if ($user->isStudent())
                                        <x-nav-link :href="route('assessments.index')" icon="clipboard-check" voice="assessments" voice-key="1" :active="request()->routeIs('assessments.*')">Asesmen Minat</x-nav-link>
                                        <x-nav-link :href="route('consultation.index')" icon="message" voice="consultation" voice-key="2" :active="request()->routeIs('consultation.*')">Konsultasi AI</x-nav-link>
                                    @endif
                                    <x-nav-link :href="route('careers.index')" icon="book" voice="careers" :voice-key="$user->isStudent() ? '3' : '5'" :active="request()->routeIs('careers.index', 'careers.show')">Informasi Karier</x-nav-link>
                                    <x-nav-link :href="route('careers.compare')" icon="columns" voice="compare" voice-key="6" :active="request()->routeIs('careers.compare')">Bandingkan Jurusan</x-nav-link>
                                </ul>
                            </div>
                            <div>
                                <p class="px-3 text-xs font-bold tracking-wider text-muted uppercase">Bimbingan</p>
                                <ul class="mt-2 space-y-1">
                                    <x-nav-link :href="route('referrals.index')" icon="users" voice="referrals" :voice-key="$user->isStudent() ? '5' : '1'" :active="request()->routeIs('referrals.*')">{{ $user->isStudent() ? 'Rujukan Guru BK' : 'Rujukan Siswa' }}</x-nav-link>
                                    <x-nav-link :href="route('schedule.index')" icon="calendar" voice="schedule" :voice-key="$user->isStudent() ? '4' : '2'" :active="request()->routeIs('schedule.*')">Jadwal Bimbingan</x-nav-link>
                                    @if ($user->isCounselor())
                                        <x-nav-link :href="route('service-plans.index')" icon="file-text" voice="service-plans" voice-key="3" :active="request()->routeIs('service-plans.*')">Penyusunan RPL</x-nav-link>
                                        <x-nav-link :href="route('reports.index')" icon="chart" voice="reports" voice-key="4" :active="request()->routeIs('reports.*')">Laporan</x-nav-link>
                                    @endif
                                </ul>
                            </div>
                            <div>
                                <p class="px-3 text-xs font-bold tracking-wider text-muted uppercase">Bantuan</p>
                                <ul class="mt-2 space-y-1">
                                    <x-nav-link :href="route('accessibility')" icon="accessibility" voice="accessibility" voice-key="7" :active="request()->routeIs('accessibility')">Panduan Suara</x-nav-link>
                                </ul>
                            </div>
                        </nav>

                        <div class="flex items-center gap-3 rounded-2xl border border-line bg-page p-3 short:py-2">
                            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-accent-soft font-bold text-accent" aria-hidden="true">
                                {{ Str::upper(Str::substr($user->name, 0, 1)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-bold">{{ $user->name }}</p>
                                <p class="truncate text-sm text-muted">{{ $user->roleLabel() }}@if ($user->class_name) · {{ $user->class_name }}@endif</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="grid size-10 place-items-center rounded-xl text-muted hover:bg-danger-soft hover:text-danger" title="Keluar">
                                    <x-icon name="log-out" /><span class="sr-only">Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <div class="min-w-0">
                    <main id="main" tabindex="-1" class="mx-auto max-w-6xl px-4 py-8 focus:outline-none sm:px-6 lg:px-10 lg:py-10">
                        @include('partials.flash')
                        {{ $slot }}
                    </main>
                    <footer class="no-print mx-auto max-w-6xl px-4 pb-8 text-sm text-muted sm:px-6 lg:px-10" data-no-read>
                        Nexa adalah alat pendukung layanan BK bidang karier, bukan penentu jurusan. Diskusikan hasil eksplorasimu dengan guru BK.
                    </footer>
                </div>
            </div>

            {{-- Phones in voice mode: one large, always-in-the-same-place button for spoken navigation
                 (replaces the number keys). Shown by resources/js/accessibility.js. --}}
            <button type="button" data-voice-fab hidden aria-pressed="false"
                aria-label="Bicara. Ketuk, lalu ucapkan nama menu, misalnya asesmen, konsultasi, atau dasbor."
                class="no-print fixed inset-x-4 bottom-[max(1rem,env(safe-area-inset-bottom))] z-40 flex min-h-16 items-center justify-center gap-3 rounded-full bg-brand text-xl font-bold text-brand-ink shadow-lg ring-4 ring-page aria-pressed:bg-brand-strong">
                <x-icon name="mic" class="size-7" /><span data-voice-fab-label>Bicara</span>
            </button>
        @else
            <header @class(['no-print sticky top-[var(--toolbar-h)] z-30', 'border-b border-line bg-card' => ! $hero, 'bg-page' => $hero]) data-no-read>
                <div class="mx-auto grid max-w-7xl grid-cols-[auto_1fr] items-center gap-3 px-4 py-4 md:grid-cols-[1fr_auto_1fr]">
                    <a href="{{ route('home') }}" class="justify-self-start"><x-logo /></a>
                    <nav aria-label="Navigasi utama" class="col-span-2 row-start-2 md:col-span-1 md:row-start-auto">
                        <ul class="flex flex-wrap items-center justify-center gap-1 font-semibold">
                            @foreach ([['home', 'Beranda', null], ['accessibility', 'Panduan Suara', 'accessibility'], ['login', 'Masuk', 'login']] as [$routeName, $label, $voice])
                                @php($isCurrent = request()->routeIs($routeName))
                                <li>
                                    <a href="{{ route($routeName) }}" @if ($voice) data-voice-nav="{{ $voice }}" @endif @if ($isCurrent) aria-current="page" @endif
                                        @class(['inline-flex min-h-11 items-center border-b-2 px-3 transition-colors', 'border-brand text-brand' => $isCurrent, 'border-transparent text-ink hover:border-brand/40 hover:text-brand' => ! $isCurrent])>{{ $label }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                    <a href="{{ route('register') }}" data-voice-nav="register" @if (request()->routeIs('register')) aria-current="page" @endif
                        class="inline-flex min-h-11 items-center justify-self-end rounded-full border-2 border-brand px-5 font-bold text-brand transition-colors hover:bg-brand hover:text-brand-ink">Daftar Siswa</a>
                </div>
            </header>

            <main id="main" tabindex="-1" class="mx-auto max-w-7xl px-4 py-10 focus:outline-none">
                @include('partials.flash')
                {{ $slot }}
            </main>

            <footer @class(['no-print py-8 text-center text-sm text-muted', 'border-t border-line' => ! $hero]) data-no-read>
                Nexa adalah alat pendukung layanan BK bidang karier, bukan penentu jurusan.
            </footer>

            @include('partials.voice-guide')
        @endauth
    </body>
</html>

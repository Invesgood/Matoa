@props(['title' => null])

@php
    $user = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#1d6b47">
        <title>{{ $title ? $title.' · ' : '' }}Matoa</title>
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
    <body class="min-h-screen font-sans antialiased">
        <a href="#main" class="sr-only z-[60] rounded-xl bg-brand px-5 py-3 font-bold text-brand-ink focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
            Lewati ke konten utama
        </a>

        <div id="a11y-announcer" class="sr-only" role="status" aria-live="polite"></div>

        {{-- Accessibility bar: always first, so screen reader and keyboard users reach it immediately. --}}
        <section aria-label="Alat aksesibilitas" class="no-print bg-brand-strong text-white high-contrast:border-b high-contrast:border-line" data-no-read>
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-2 px-4 py-2 text-sm">
                @guest
                    <button type="button" data-voice-guide-start data-requires-speech
                        class="inline-flex min-h-9 items-center gap-2 rounded-lg bg-white px-3 font-bold text-brand-strong hover:bg-brand-soft">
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

            <div id="a11y-panel" hidden class="border-t border-white/15">
                <div class="mx-auto grid max-w-7xl gap-4 px-4 py-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <p class="text-xs font-bold tracking-wide text-white/70 uppercase">Mode suara</p>
                        <button type="button" data-a11y-toggle="voiceMode" aria-pressed="false"
                            class="group mt-2 inline-flex min-h-11 items-center gap-3 rounded-xl bg-white/10 px-3 font-semibold hover:bg-white/20 aria-pressed:bg-white aria-pressed:text-brand-strong">
                            <span class="relative h-6 w-11 rounded-full bg-white/30 transition-colors group-aria-pressed:bg-brand" aria-hidden="true">
                                <span class="absolute top-1 left-1 size-4 rounded-full bg-white transition-transform group-aria-pressed:translate-x-5"></span>
                            </span>
                            Bacakan otomatis
                        </button>
                    </div>
                    <div>
                        <p class="text-xs font-bold tracking-wide text-white/70 uppercase">Kontras</p>
                        <button type="button" data-a11y-toggle="highContrast" aria-pressed="false"
                            class="group mt-2 inline-flex min-h-11 items-center gap-3 rounded-xl bg-white/10 px-3 font-semibold hover:bg-white/20 aria-pressed:bg-white aria-pressed:text-brand-strong">
                            <span class="relative h-6 w-11 rounded-full bg-white/30 transition-colors group-aria-pressed:bg-brand" aria-hidden="true">
                                <span class="absolute top-1 left-1 size-4 rounded-full bg-white transition-transform group-aria-pressed:translate-x-5"></span>
                            </span>
                            Kontras tinggi
                        </button>
                    </div>
                    <div>
                        <p class="text-xs font-bold tracking-wide text-white/70 uppercase">Ukuran teks</p>
                        <div class="mt-2 inline-flex items-center gap-1 rounded-xl bg-white/10 p-1">
                            <button type="button" data-a11y-font-down class="grid size-9 place-items-center rounded-lg font-bold hover:bg-white/20" aria-label="Perkecil teks">A−</button>
                            <span data-a11y-font-value class="w-14 text-center font-semibold">100%</span>
                            <button type="button" data-a11y-font-up class="grid size-9 place-items-center rounded-lg text-lg font-bold hover:bg-white/20" aria-label="Perbesar teks">A+</button>
                        </div>
                    </div>
                    <div data-requires-speech>
                        <label for="a11y-rate" class="text-xs font-bold tracking-wide text-white/70 uppercase">Kecepatan suara</label>
                        <select id="a11y-rate" data-a11y-rate class="mt-2 block min-h-11 w-full rounded-xl border-0 bg-white px-3 font-semibold text-brand-strong">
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
            <div class="lg:grid lg:min-h-[calc(100vh-3rem)] lg:grid-cols-[17rem_1fr] print:block">
                {{-- Mobile top bar --}}
                <header class="no-print sticky top-0 z-30 flex items-center justify-between border-b border-line bg-card/95 px-4 py-3 backdrop-blur lg:hidden" data-no-read>
                    <a href="{{ route('dashboard') }}"><x-logo /></a>
                    <button type="button" data-disclosure="sidebar" aria-expanded="false" aria-controls="sidebar"
                        class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-line px-3 font-semibold">
                        <x-icon name="menu" /> Menu
                    </button>
                </header>

                <aside id="sidebar" data-toggle-class="max-lg:hidden"
                    class="no-print border-b border-line bg-card max-lg:hidden lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto lg:border-r lg:border-b-0" data-no-read>
                    <div class="flex h-full flex-col gap-5 p-4">
                        <a href="{{ route('dashboard') }}" class="hidden px-2 lg:block"><x-logo /></a>

                        <nav aria-label="Navigasi utama" class="flex-1 space-y-5">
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
                                    <x-nav-link :href="route('referrals.index')" icon="users" voice="referrals" :voice-key="$user->isStudent() ? '5' : '1'" :active="request()->routeIs('referrals.*')">Rujukan Guru BK</x-nav-link>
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

                        <div class="flex items-center gap-3 rounded-2xl border border-line bg-page p-3">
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
                        Matoa adalah alat pendukung layanan BK bidang karier, bukan penentu jurusan. Diskusikan hasil eksplorasimu dengan guru BK.
                    </footer>
                </div>
            </div>
        @else
            <header class="no-print border-b border-line bg-card" data-no-read>
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3">
                    <a href="{{ route('home') }}"><x-logo /></a>
                    <nav aria-label="Navigasi utama">
                        <ul class="flex flex-wrap items-center gap-2 font-semibold">
                            <li><a href="{{ route('accessibility') }}" data-voice-nav="accessibility" @if (request()->routeIs('accessibility')) aria-current="page" @endif class="inline-flex min-h-11 items-center gap-2 rounded-xl px-3 text-muted hover:bg-brand-soft hover:text-brand"><x-icon name="accessibility" /> Panduan Suara</a></li>
                            <li><a href="{{ route('login') }}" data-voice-nav="login" @if (request()->routeIs('login')) aria-current="page" @endif class="inline-flex min-h-11 items-center rounded-xl px-4 hover:bg-brand-soft hover:text-brand">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-xl bg-brand px-4 text-brand-ink shadow-sm hover:bg-brand-strong">Daftar Siswa</a></li>
                        </ul>
                    </nav>
                </div>
            </header>

            <main id="main" tabindex="-1" class="mx-auto max-w-7xl px-4 py-10 focus:outline-none">
                @include('partials.flash')
                {{ $slot }}
            </main>

            <footer class="no-print border-t border-line py-8 text-center text-sm text-muted" data-no-read>
                Matoa adalah alat pendukung layanan BK bidang karier, bukan penentu jurusan.
            </footer>

            @include('partials.voice-guide')
        @endauth
    </body>
</html>

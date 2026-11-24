{{--
    Shared look for error pages. Standalone (no session, no menu), because some errors happen
    before the session starts, e.g. a 404 or an expired form (419).
--}}
@props(['code', 'title', 'message', 'reload' => false])

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#6463b1">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <title>{{ $title }} · Nexa</title>
        @fonts
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen antialiased">
        <main class="mx-auto flex min-h-screen max-w-xl flex-col items-center justify-center px-4 py-12 text-center">
            <a href="{{ url('/') }}" aria-label="Nexa, ke beranda"><x-logo /></a>

            <p class="mt-10 font-display text-7xl font-black text-brand" aria-hidden="true">{{ $code }}</p>
            <h1 class="mt-2 font-display text-3xl font-black text-ink">{{ $title }}</h1>
            <p class="mt-3 text-lg text-muted">{{ $message }}</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @if ($reload)
                    <button type="button" onclick="location.reload()"
                        class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-brand px-5 font-bold text-brand-ink hover:bg-brand-strong">
                        <x-icon name="refresh" class="size-5" /> Muat ulang halaman
                    </button>
                @endif
                <button type="button" onclick="history.length > 1 ? history.back() : (location.href = '{{ url('/') }}')"
                    class="inline-flex min-h-11 items-center gap-2 rounded-xl border-2 border-line bg-card px-5 font-bold text-ink hover:border-brand hover:text-brand">
                    <x-icon name="arrow-left" class="size-5" /> Kembali
                </button>
                <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-brand-soft px-5 font-bold text-brand hover:bg-brand hover:text-brand-ink">
                    <x-icon name="home" class="size-5" /> Ke halaman utama
                </a>
            </div>

            <p class="mt-10 text-sm text-muted">Kalau masalah ini terus muncul, sampaikan kepada guru BK atau pengelola sekolah.</p>
        </main>
    </body>
</html>

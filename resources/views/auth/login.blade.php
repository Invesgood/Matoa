<x-layouts.app title="Masuk">
    <div class="mx-auto grid max-w-5xl overflow-hidden rounded-3xl border border-line bg-card shadow-md lg:grid-cols-2">
        <div class="hidden flex-col justify-between bg-brand-strong p-10 text-white lg:flex" data-no-read>
            <x-logo light />
            <div>
                <p class="text-3xl font-extrabold leading-tight">Selamat datang kembali!</p>
                <p class="mt-3 text-white/85">Lanjutkan eksplorasi kariermu. Gunakan tombol "Bacakan halaman" di bagian atas kapan saja.</p>
            </div>
            <p class="text-sm text-white/70">Untuk siswa dan guru BK.</p>
        </div>
        <div class="p-6 sm:p-10">
            <h1 class="text-3xl font-extrabold tracking-tight">Masuk ke Nexa</h1>
            <p class="mt-2 text-muted">Gunakan email dan kata sandi akunmu.</p>
            <div class="mt-6"><x-error-summary /></div>
            <form method="POST" action="{{ route('login') }}" class="space-y-5" data-plain-sign-in>
                @csrf
                <x-field name="email" label="Email" type="email" autocomplete="email" dictate="email" required autofocus />
                <x-field name="password" label="Kata sandi" type="password" autocomplete="current-password" required />
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="remember" value="1" class="size-5 accent-brand">
                    Ingat saya di perangkat ini
                </label>
                <x-button class="w-full" size="lg">Masuk</x-button>
            </form>
            <p class="mt-6 text-center text-muted">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-brand underline underline-offset-4">Daftar sebagai siswa</a></p>
        </div>
    </div>
</x-layouts.app>

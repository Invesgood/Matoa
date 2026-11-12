<x-layouts.app title="Masuk">
    <div class="mx-auto max-w-md">
        <x-page-header title="Masuk ke CARIS AI" description="Untuk siswa dan guru BK." />
        <x-error-summary />
        <x-card>
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <x-field name="email" label="Email" type="email" autocomplete="email" required autofocus />
                <x-field name="password" label="Kata sandi" type="password" autocomplete="current-password" required />
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember" value="1" class="size-5">
                    Ingat saya
                </label>
                <x-button class="w-full">Masuk</x-button>
            </form>
            <p class="mt-4 text-muted">Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-brand underline">Daftar sebagai siswa</a>.</p>
        </x-card>
    </div>
</x-layouts.app>

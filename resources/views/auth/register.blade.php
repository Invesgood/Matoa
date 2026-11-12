<x-layouts.app title="Daftar">
    <div class="mx-auto max-w-md">
        <x-page-header title="Daftar akun siswa" description="Akun guru BK dibuatkan oleh pihak sekolah." />
        <x-error-summary />
        <x-card>
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <x-field name="name" label="Nama" autocomplete="name" required autofocus />
                <x-field name="class_name" label="Kelas" hint="Contoh: XII IPA 2" />
                <x-field name="email" label="Email" type="email" autocomplete="email" required />
                <x-field name="password" label="Kata sandi" type="password" autocomplete="new-password" hint="Minimal 8 karakter." required />
                <x-field name="password_confirmation" label="Ulangi kata sandi" type="password" autocomplete="new-password" required />
                <x-button class="w-full">Daftar</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.app>

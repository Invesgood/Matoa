<x-layouts.app title="Daftar">
    <div class="mx-auto grid max-w-5xl overflow-hidden rounded-3xl border border-line bg-card shadow-md lg:grid-cols-2">
        <div class="hidden flex-col justify-between bg-brand-strong p-10 text-white lg:flex" data-no-read>
            <x-logo light />
            <ul class="space-y-4">
                @foreach (['Kenali minatmu lewat asesmen singkat', 'Tanya jurusan dan karier kapan saja', 'Bisa dipakai dengan suara'] as $point)
                    <li class="flex items-center gap-3 font-semibold">
                        <span class="grid size-8 place-items-center rounded-full bg-white/15"><x-icon name="check" class="size-4" /></span>{{ $point }}
                    </li>
                @endforeach
            </ul>
            <p class="text-sm text-white/70">Akun guru BK dibuatkan oleh pihak sekolah.</p>
        </div>
        <div class="p-6 sm:p-10">
            <h1 class="text-3xl font-extrabold tracking-tight">Daftar akun siswa</h1>
            <p class="mt-2 text-muted">Hanya butuh satu menit.</p>
            <div class="mt-6"><x-error-summary /></div>
            <form method="POST" action="{{ route('register') }}" class="space-y-5" data-plain-sign-in>
                @csrf
                <x-field name="name" label="Nama" autocomplete="name" dictate="name" required autofocus />
                <x-field name="class_name" label="Kelas" hint="Contoh: XII IPA 2" dictate="class" />
                <x-field name="email" label="Email" type="email" autocomplete="email" dictate="email" hint="Bisa diucapkan, misalnya: rani at gmail titik com." required />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-field name="password" label="Kata sandi" type="password" autocomplete="new-password" hint="Minimal 8 karakter." required />
                    <x-field name="password_confirmation" label="Ulangi kata sandi" type="password" autocomplete="new-password" hint="Ketik ulang yang sama." required />
                </div>
                <x-button class="w-full" size="lg">Buat akun</x-button>
            </form>
            <p class="mt-6 text-center text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-brand underline underline-offset-4">Masuk</a></p>
        </div>
    </div>
</x-layouts.app>

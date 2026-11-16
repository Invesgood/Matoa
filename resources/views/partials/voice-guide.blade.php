{{--
    Voice-guided pop-up for blind visitors: a numbered menu (1 buat akun, 2 masuk, 3 bantuan),
    then one question at a time for registration or login. Driven by resources/js/voice-guide.js.
--}}
<dialog id="voice-guide" data-voice-guide-dialog
    data-register-url="{{ route('register') }}" data-login-url="{{ route('login') }}"
    aria-labelledby="voice-guide-title" aria-describedby="voice-guide-prompt"
    class="m-auto w-[min(36rem,calc(100%-2rem))] rounded-3xl border border-line bg-card p-0 text-ink shadow-md backdrop:bg-black/60">
    <div class="p-6 sm:p-8" tabindex="-1" data-guide-body>
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-full bg-brand text-brand-ink" aria-hidden="true"><x-icon name="volume" /></span>
                <h2 id="voice-guide-title" class="text-xl font-extrabold">Mode suara Matoa</h2>
            </div>
            <button type="button" data-guide-close class="inline-flex min-h-10 items-center gap-1.5 rounded-xl px-3 text-sm font-semibold text-muted hover:bg-brand-soft">
                <x-icon name="x" class="size-4" /> Tutup <kbd class="text-xs">(Esc)</kbd>
            </button>
        </div>

        <p id="voice-guide-prompt" data-guide-prompt aria-live="assertive" class="mt-5 text-lg font-semibold"></p>

        {{-- Number choices, also clickable for a sighted helper. --}}
        <ul data-guide-choices class="mt-5 grid gap-2"></ul>

        <form data-guide-form hidden class="mt-5 space-y-3" novalidate>
            <label for="voice-guide-input" data-guide-label class="block font-semibold"></label>
            <input id="voice-guide-input" data-guide-input
                class="block w-full rounded-xl border-2 border-line bg-card px-4 py-3 text-lg focus:border-brand focus:outline-none">
            <p data-guide-error role="alert" class="flex items-center gap-1.5 font-semibold text-danger" hidden></p>
            <div class="flex flex-wrap gap-2">
                <x-button icon="arrow-right">Lanjut (Enter)</x-button>
                <x-button type="button" variant="secondary" data-guide-back>Kembali ke menu</x-button>
            </div>
        </form>

        <p data-guide-status role="status" class="mt-4 text-sm text-muted"></p>
    </div>
</dialog>

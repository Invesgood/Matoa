import { onCtrlAlone, saveSettings, settings, speak, stopSpeaking } from './speech';

/**
 * Voice-guided start for blind visitors. "Aktifkan mode suara" opens a pop-up that speaks a
 * numbered menu, then asks one thing at a time (name, email, password, remember me) so the
 * visitor only types into a single field and presses Enter. Everything happens on one page,
 * because browsers only allow speech after the visitor has pressed something on that page.
 */
const WELCOME = 'Selamat datang di website Matoa, teman pemilihan jurusan.';

const MENU = {
    prompt: 'Tekan 1 jika Anda belum punya akun. Tekan 2 jika ingin masuk. Tekan 3 jika ingin bantuan. Tekan Ctrl kapan saja untuk mengulang instruksi.',
    choices: [
        { key: '1', label: 'Buat akun baru', action: 'register' },
        { key: '2', label: 'Masuk ke akun', action: 'login' },
        { key: '3', label: 'Bantuan', action: 'help' },
        { key: '9', label: 'Ulangi pilihan', action: 'repeat' },
    ],
};

const HELP =
    'Bantuan. Mode suara akan membimbing Anda dengan suara. Pilih menu dengan menekan angka di keyboard. ' +
    'Saat diminta mengetik, ketik jawaban Anda lalu tekan Enter. Tekan Ctrl kapan saja untuk mengulang instruksi, dan Escape untuk kembali ke menu. ' +
    'Setelah masuk, setiap kali halaman baru terbuka, tekan tombol Ctrl untuk mendengarkan panduan halaman itu. ' +
    'Di dalam Matoa, tekan angka untuk membuka menu, tekan 0 untuk kembali ke dasbor, dan tekan Ctrl untuk mengulang panduan.';

const isEmail = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

const REMEMBER_STEP = {
    name: 'remember',
    choice: true,
    prompt: 'Apakah Matoa perlu mengingat akun Anda di perangkat ini, supaya lain kali tidak perlu masuk lagi? Tekan 1 untuk ya. Tekan 2 untuk tidak.',
    choices: [
        { key: '1', label: 'Ya, ingat saya', value: '1' },
        { key: '2', label: 'Tidak', value: '0' },
    ],
};

const FLOWS = {
    register: {
        title: 'Buat akun baru',
        start: 'Buat akun baru. Saya akan menanyakan beberapa hal satu per satu.',
        steps: [
            { name: 'name', label: 'Nama lengkap', type: 'text', autocomplete: 'name',
                prompt: 'Ketikkan nama lengkap Anda, lalu tekan Enter.',
                validate: (value) => (value.trim() ? null : 'Nama belum diisi. Ketikkan nama Anda, lalu tekan Enter.') },
            { name: 'email', label: 'Email', type: 'email', autocomplete: 'email',
                prompt: 'Ketikkan alamat email Anda, lalu tekan Enter.',
                validate: (value) => (isEmail(value.trim()) ? null : 'Alamat email belum benar. Contoh: nama at gmail titik com. Ketik ulang, lalu tekan Enter.') },
            { name: 'password', label: 'Kata sandi', type: 'password', autocomplete: 'new-password',
                prompt: 'Buat kata sandi, minimal 8 huruf atau angka. Ketikkan, lalu tekan Enter.',
                validate: (value) => (value.length >= 8 ? null : `Kata sandi baru ${value.length} karakter. Minimal 8. Ketik ulang, lalu tekan Enter.`) },
            { name: 'password_confirmation', label: 'Ulangi kata sandi', type: 'password', autocomplete: 'new-password',
                prompt: 'Ketik ulang kata sandi yang sama, untuk memastikan tidak ada salah ketik. Lalu tekan Enter.',
                validate: (value, data) => (value === data.password ? null : 'Kata sandi tidak sama. Mari ulangi dari membuat kata sandi.'),
                onInvalid: 'password' },
            REMEMBER_STEP,
        ],
    },
    login: {
        title: 'Masuk ke akun',
        start: 'Masuk ke akun.',
        steps: [
            { name: 'email', label: 'Email', type: 'email', autocomplete: 'email',
                prompt: 'Ketikkan email akun Anda, lalu tekan Enter.',
                validate: (value) => (isEmail(value.trim()) ? null : 'Alamat email belum benar. Ketik ulang, lalu tekan Enter.') },
            { name: 'password', label: 'Kata sandi', type: 'password', autocomplete: 'current-password',
                prompt: 'Ketikkan kata sandi Anda, lalu tekan Enter.',
                validate: (value) => (value ? null : 'Kata sandi belum diisi. Ketikkan, lalu tekan Enter.') },
            REMEMBER_STEP,
        ],
    },
};

export function initVoiceGuide() {
    const dialog = document.querySelector('[data-voice-guide-dialog]');

    if (!dialog) {
        return;
    }

    const body = dialog.querySelector('[data-guide-body]');
    const prompt = dialog.querySelector('[data-guide-prompt]');
    const choiceList = dialog.querySelector('[data-guide-choices]');
    const form = dialog.querySelector('[data-guide-form]');
    const label = dialog.querySelector('[data-guide-label]');
    const input = dialog.querySelector('[data-guide-input]');
    const error = dialog.querySelector('[data-guide-error]');
    const status = dialog.querySelector('[data-guide-status]');
    const title = dialog.querySelector('#voice-guide-title');

    /** @type {{ flow: string|null, step: number, data: Record<string, string>, choices: Array|null, submitting: boolean }} */
    const state = { flow: null, step: 0, data: {}, choices: null, submitting: false };

    const say = (text) => {
        prompt.textContent = text;

        return speak(text);
    };

    const showChoices = (choices) => {
        state.choices = choices;
        form.hidden = true;
        choiceList.replaceChildren(...choices.map((choice) => {
            const item = document.createElement('li');
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'flex w-full min-h-12 items-center gap-3 rounded-xl border-2 border-line px-4 text-left font-semibold hover:border-brand';
            button.innerHTML = `<kbd class="grid size-8 place-items-center rounded-lg bg-brand text-brand-ink">${choice.key}</kbd>`;
            button.append(document.createTextNode(choice.label));
            button.addEventListener('click', () => choose(choice.key));
            item.append(button);

            return item;
        }));
        body.focus();
    };

    const showMenu = (intro = '') => {
        state.flow = null;
        state.data = {};
        title.textContent = 'Mode suara Matoa';
        status.textContent = '';
        showChoices(MENU.choices);
        say(`${intro} ${MENU.prompt}`.trim());
    };

    const showStep = (prefix = '') => {
        const step = FLOWS[state.flow].steps[state.step];
        error.hidden = true;

        if (step.choice) {
            showChoices(step.choices);
            say(`${prefix} ${step.prompt}`.trim());

            return;
        }

        state.choices = null;
        choiceList.replaceChildren();
        form.hidden = false;
        label.textContent = step.label;
        input.type = step.type;
        input.autocomplete = step.autocomplete;
        input.value = step.type === 'password' ? '' : (state.data[step.name] ?? '');
        input.focus();
        say(`${prefix} ${step.prompt}`.trim());
    };

    const startFlow = (flow) => {
        state.flow = flow;
        state.step = 0;
        state.data = {};
        title.textContent = FLOWS[flow].title;
        showStep(FLOWS[flow].start);
    };

    const goToStep = (name, message) => {
        state.step = FLOWS[state.flow].steps.findIndex((step) => step.name === name);
        showStep(message);
    };

    const next = () => {
        state.step++;

        if (state.step < FLOWS[state.flow].steps.length) {
            showStep();
        } else {
            submit();
        }
    };

    const choose = (key) => {
        const choice = state.choices?.find((option) => option.key === key);

        if (!choice || state.submitting) {
            return;
        }

        stopSpeaking();

        if (state.flow === null) {
            if (choice.action === 'register' || choice.action === 'login') {
                startFlow(choice.action);
            } else if (choice.action === 'help') {
                say(`${HELP} ${MENU.prompt}`);
            } else {
                showMenu();
            }

            return;
        }

        state.data[FLOWS[state.flow].steps[state.step].name] = choice.value;
        say(choice.value === '1' ? 'Baik, akun Anda akan diingat.' : 'Baik.');
        next();
    };

    const submit = async () => {
        state.submitting = true;
        title.textContent = 'Memproses...';
        say(state.flow === 'register' ? 'Sedang membuat akun Anda. Mohon tunggu.' : 'Sedang masuk. Mohon tunggu.');

        const url = state.flow === 'register' ? dialog.dataset.registerUrl : dialog.dataset.loginUrl;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(state.data),
            });
            const data = await response.json().catch(() => ({}));

            if (response.status === 422 && data.errors) {
                state.submitting = false;
                const [field, messages] = Object.entries(data.errors)[0];
                const target = field === 'email' && state.flow === 'login' ? 'email' : field;
                title.textContent = FLOWS[state.flow].title;
                goToStep(FLOWS[state.flow].steps.some((step) => step.name === target) ? target : FLOWS[state.flow].steps[0].name, messages[0]);

                return;
            }

            if (!response.ok) {
                throw new Error();
            }

            settings.voiceMode = true;
            saveSettings();
            title.textContent = 'Berhasil';
            choiceList.replaceChildren();
            form.hidden = true;
            status.textContent = 'Mohon tunggu sebentar, sedang membuka dasbor...';

            const opening = state.flow === 'register' ? `Akun berhasil dibuat. Selamat datang, ${data.name}.` : `Berhasil masuk. Selamat datang, ${data.name}.`;
            const message = `${opening} Silakan tunggu sebentar, Matoa sedang membuka dasbor. Biasanya sekitar 3 detik. Setelah halaman terbuka, tekan tombol Ctrl untuk mendengarkan panduan dasbor.`;

            // Never wait forever: some speech engines never report the end of an utterance.
            const speakWithLimit = () => Promise.race([
                say(message),
                new Promise((resolve) => window.setTimeout(() => resolve('timeout'), 20000)),
            ]);

            let result = await speakWithLimit();

            // The "please wait" message must be heard before the page changes, so try once more
            // if it was cut off.
            if (result === 'interrupted') {
                result = await speakWithLimit();
            }

            window.setTimeout(() => {
                window.location.href = data.redirect;
            }, result === 'done' ? 300 : 4000);
        } catch {
            state.submitting = false;
            title.textContent = FLOWS[state.flow].title;
            showMenu('Maaf, terjadi gangguan koneksi.');
        }
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const step = FLOWS[state.flow].steps[state.step];
        const value = input.value;
        const problem = step.validate(value, state.data);

        if (problem) {
            error.textContent = problem;
            error.hidden = false;

            if (step.onInvalid) {
                goToStep(step.onInvalid, problem);
            } else {
                input.value = step.type === 'password' ? '' : value;
                say(problem);
            }

            return;
        }

        state.data[step.name] = step.type === 'email' ? value.trim() : value;
        next();
    });

    // Ctrl on its own repeats the current instruction, also while typing in the field.
    onCtrlAlone(dialog, () => {
        if (prompt.textContent) {
            speak(prompt.textContent);
        }
    });

    dialog.querySelector('[data-guide-back]').addEventListener('click', () => showMenu());
    dialog.querySelector('[data-guide-close]').addEventListener('click', () => dialog.close());

    dialog.addEventListener('keydown', (event) => {
        if (state.choices && /^[0-9]$/.test(event.key) && !event.ctrlKey && !event.altKey && !event.metaKey) {
            event.preventDefault();
            choose(event.key);
        }
    });

    // Escape inside a step goes back to the menu; on the menu it closes the pop-up.
    dialog.addEventListener('cancel', (event) => {
        if (state.flow !== null && !state.submitting) {
            event.preventDefault();
            showMenu('Kembali ke menu.');
        }
    });

    dialog.addEventListener('close', () => {
        stopSpeaking();
        state.flow = null;
    });

    const open = () => {
        if (!dialog.open) {
            dialog.showModal();
        }

        showMenu(WELCOME);
    };

    document.querySelectorAll('[data-voice-guide-start]').forEach((button) => {
        button.addEventListener('click', () => {
            settings.voiceMode = true;
            saveSettings();
            open();
        });
    });
}

import { canListen, isTouchDevice, listenErrorMessage, onCtrlAlone, saveSettings, settings, speak, stopSpeaking } from './speech';
import { setPasswordVisible } from './ui';
import { dictateValue } from './voice-input';

/**
 * Voice-guided start for blind visitors. "Aktifkan mode suara" opens a pop-up that speaks a
 * numbered menu, then asks one thing at a time (name, email, password, remember me) so the
 * visitor only types into a single field and presses Enter. Everything happens on one page,
 * because browsers only allow speech after the visitor has pressed something on that page.
 *
 * On phones the same pop-up works with big buttons instead of number keys: instructions are put
 * in an aria-live region for TalkBack or VoiceOver to read, and Nexa does not speak on its own.
 */
const WELCOME = 'Selamat datang di website Nexa, teman pemilihan jurusan.';

const MENU = isTouchDevice
    ? {
          prompt: 'Pilih salah satu tombol di bawah: Buat akun baru, Masuk ke akun, atau Bantuan.',
          choices: [
              { key: '1', label: 'Buat akun baru', action: 'register' },
              { key: '2', label: 'Masuk ke akun', action: 'login' },
              { key: '3', label: 'Bantuan', action: 'help' },
          ],
      }
    : {
          prompt: 'Tekan 1 jika Anda belum punya akun. Tekan 2 jika ingin masuk. Tekan 3 jika ingin bantuan. Tekan Ctrl kapan saja untuk mengulang instruksi.',
          choices: [
              { key: '1', label: 'Buat akun baru', action: 'register' },
              { key: '2', label: 'Masuk ke akun', action: 'login' },
              { key: '3', label: 'Bantuan', action: 'help' },
              { key: '9', label: 'Ulangi pilihan', action: 'repeat' },
          ],
      };

const HELP = isTouchDevice
    ? 'Bantuan. Mode suara membimbing Anda langkah demi langkah. Pilih tombol dengan ketuk dua kali jika memakai TalkBack atau VoiceOver. ' +
      'Saat diminta mengetik, ketik jawaban lalu ketuk tombol Lanjut. ' +
      'Setelah masuk, ketuk tombol Bicara di bagian bawah layar, lalu ucapkan nama menu, misalnya asesmen, konsultasi, jadwal, atau dasbor.'
    : 'Bantuan. Mode suara akan membimbing Anda dengan suara. Pilih menu dengan menekan angka di keyboard. ' +
      'Saat diminta mengetik, ketik jawaban Anda lalu tekan Enter. Tekan Ctrl kapan saja untuk mengulang instruksi, dan Escape untuk kembali ke menu. ' +
      'Setelah masuk, setiap kali halaman baru terbuka, tekan tombol Ctrl untuk mendengarkan panduan halaman itu. ' +
      'Di dalam Nexa, tekan angka untuk membuka menu, tekan 0 untuk kembali ke dasbor, dan tekan Ctrl untuk mengulang panduan.';

/**
 * Rewrite keyboard instructions for phones ("tekan Enter" becomes "ketuk tombol Lanjut", number
 * choices become named buttons).
 */
function forDevice(text) {
    if (!isTouchDevice) {
        return text;
    }

    return text
        .replace(/Tekan 1 untuk ya\. Tekan 2 untuk tidak\./, 'Pilih tombol Ya atau Tidak.')
        .replace(/,? ?lalu tekan Enter/gi, ', lalu ketuk tombol Lanjut')
        .replace(/Lalu tekan Enter/g, 'Lalu ketuk tombol Lanjut')
        .replace(/tekan Enter/gi, 'ketuk tombol Lanjut');
}

const isEmail = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

const REMEMBER_STEP = {
    name: 'remember',
    choice: true,
    prompt: 'Apakah Nexa perlu mengingat akun Anda di perangkat ini, supaya lain kali tidak perlu masuk lagi? Tekan 1 untuk ya. Tekan 2 untuk tidak.',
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
            { name: 'name', label: 'Nama lengkap', type: 'text', autocomplete: 'name', dictate: 'name',
                prompt: 'Ketikkan nama lengkap Anda, lalu tekan Enter.',
                validate: (value) => (value.trim() ? null : 'Nama belum diisi. Ketikkan nama Anda, lalu tekan Enter.') },
            { name: 'email', label: 'Email', type: 'email', autocomplete: 'email', dictate: 'email',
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
            { name: 'email', label: 'Email', type: 'email', autocomplete: 'email', dictate: 'email',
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
    const passwordToggle = dialog.querySelector('[data-password-toggle]');
    const dictateButton = dialog.querySelector('[data-guide-dictate]');

    /** @type {{ flow: string|null, step: number, data: Record<string, string>, choices: Array|null, submitting: boolean }} */
    const state = { flow: null, step: 0, data: {}, choices: null, submitting: false };

    const say = (text) => {
        prompt.textContent = forDevice(text);

        // Phones: TalkBack or VoiceOver reads the aria-live prompt, so Nexa stays quiet.
        return isTouchDevice ? Promise.resolve('done') : speak(prompt.textContent);
    };

    const showChoices = (choices) => {
        state.choices = choices;
        form.hidden = true;
        choiceList.replaceChildren(...choices.map((choice) => {
            const item = document.createElement('li');
            const button = document.createElement('button');
            button.type = 'button';
            button.className = isTouchDevice
                ? 'flex w-full min-h-16 items-center justify-center rounded-2xl border-2 border-brand bg-brand-soft px-4 text-lg font-bold text-brand-strong'
                : 'flex w-full min-h-12 items-center gap-3 rounded-xl border-2 border-line px-4 text-left font-semibold hover:border-brand';

            if (!isTouchDevice) {
                button.innerHTML = `<kbd class="grid size-8 place-items-center rounded-lg bg-brand text-brand-ink">${choice.key}</kbd>`;
            }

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
        title.textContent = 'Mode suara Nexa';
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
        setPasswordVisible(passwordToggle, false);
        input.type = step.type;
        passwordToggle.hidden = step.type !== 'password';
        input.value = step.type === 'password' ? '' : (state.data[step.name] ?? '');
        const canDictate = Boolean(step.dictate) && canListen;
        dictateButton.hidden = !canDictate;
        input.focus();

        let hint = '';

        if (canDictate) {
            hint = isTouchDevice
                ? ' Atau ketuk tombol Ucapkan, lalu sebutkan.'
                : ` Atau tekan Alt Shift V, lalu ucapkan${step.dictate === 'email' ? ', misalnya rani at gmail titik com' : ''}.`;
        }

        say(`${prefix} ${step.prompt}${hint}`.trim());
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

            // Too many attempts: say how long to wait, then go back to the menu.
            if (response.status === 429) {
                state.submitting = false;
                showMenu(data.message ?? 'Terlalu banyak percobaan. Tunggu sebentar, lalu coba lagi.');

                return;
            }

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

            // Kept short so the dashboard opens quickly. The Ctrl hint stays: browsers keep a new
            // page silent until a key is pressed, so without it the visitor would hear nothing.
            const opening = state.flow === 'register' ? `Akun dibuat. Selamat datang, ${data.name}.` : `Selamat datang, ${data.name}.`;
            const message = isTouchDevice
                ? `${opening} Dasbor sedang dibuka. Ketuk tombol Bicara di bawah layar untuk pindah menu.`
                : `${opening} Dasbor sedang dibuka. Lalu tekan Ctrl untuk panduan.`;

            if (isTouchDevice) {
                say(message);
                // Give the screen reader time to read the message before the page changes.
                window.setTimeout(() => {
                    window.location.href = data.redirect;
                }, 4000);

                return;
            }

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
            }, result === 'done' ? 200 : 3000);
        } catch {
            state.submitting = false;
            title.textContent = FLOWS[state.flow].title;
            showMenu('Maaf, terjadi gangguan koneksi.');
        }
    };

    /** Fill the current field by speaking, then read back what was heard (spelled out for email). */
    const dictateStep = async () => {
        const step = state.flow ? FLOWS[state.flow].steps[state.step] : null;

        if (!step?.dictate || state.submitting || dictateButton.getAttribute('aria-pressed') === 'true') {
            return;
        }

        dictateButton.setAttribute('aria-pressed', 'true');
        status.textContent = 'Mendengarkan... silakan bicara.';

        try {
            // A short spoken cue on computers; phones vibrate instead (inside dictateValue).
            if (!isTouchDevice) {
                await speak('Silakan bicara.');
            }

            const { value, feedback } = await dictateValue(step.dictate);
            input.value = value;
            error.hidden = true;
            say(`${feedback} Jika sudah benar, tekan Enter. Jika salah, ucapkan lagi atau ketik ulang.`);
        } catch (problem) {
            say(listenErrorMessage(problem));
        } finally {
            dictateButton.setAttribute('aria-pressed', 'false');
            status.textContent = '';
            input.focus();
        }
    };

    dictateButton.addEventListener('click', dictateStep);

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
        // Alt+Shift+V dictates into the field here, instead of running a page voice command.
        if (event.altKey && event.shiftKey && event.code === 'KeyV') {
            event.preventDefault();
            event.stopPropagation();
            dictateStep();

            return;
        }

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

import {
    announce,
    canListen,
    canSpeak,
    isTouchDevice,
    listenErrorMessage,
    listenOnce,
    onCtrlAlone,
    readableText,
    saveSettings,
    settings,
    speak,
    stopSpeaking,
    vibrate,
} from './speech';

/**
 * Spoken navigation commands. Each entry lists keywords and the nav link (data-voice-nav) it opens.
 */
const NAV_COMMANDS = [
    { keywords: ['dasbor', 'dashboard', 'dasbord', 'desbor', 'dash board', 'beranda', 'home', 'halaman utama', 'menu utama'], target: 'dashboard' },
    { keywords: ['asesmen', 'assessment', 'asesment', 'tes minat', 'minat bakat'], target: 'assessments' },
    { keywords: ['konsultasi', 'chat', 'cet', 'tanya ai', 'bertanya'], target: 'consultation' },
    { keywords: ['informasi karier', 'informasi karir', 'informasi jurusan', 'daftar jurusan', 'karier', 'karir'], target: 'careers' },
    { keywords: ['banding', 'perbandingan'], target: 'compare' },
    { keywords: ['rujukan', 'guru bk', 'konselor'], target: 'referrals' },
    { keywords: ['rpl', 'rencana pelaksanaan'], target: 'service-plans' },
    { keywords: ['laporan', 'rekap', 'report'], target: 'reports' },
    { keywords: ['jadwal', 'agenda', 'kalender'], target: 'schedule' },
    { keywords: ['aksesibilitas', 'panduan suara'], target: 'accessibility' },
    { keywords: ['daftar siswa', 'daftar akun', 'daftar', 'buat akun', 'akun baru', 'registrasi', 'register', 'sign up'], target: 'register' },
    { keywords: ['masuk', 'login'], target: 'login' },
];

const HELP_TEXT = isTouchDevice
    ? 'Ketuk tombol Bicara di bagian bawah layar, lalu ucapkan salah satu perintah: dasbor, asesmen, konsultasi, informasi karier, jadwal, rujukan guru BK, bandingkan jurusan, bacakan halaman, berhenti, perbesar teks, tampilan dan suara, atau bantuan.'
    : 'Perintah suara yang bisa kamu ucapkan: bacakan halaman, berhenti, daftar siswa, masuk, dasbor, asesmen, konsultasi, informasi karier, bandingkan jurusan, rujukan guru BK, perbesar teks, perkecil teks, kontras tinggi, buka tampilan dan suara, nyalakan atau matikan mode suara, dan bantuan. ' +
      'Pintasan keyboard: Alt Shift B untuk membacakan halaman, Alt Shift S untuk berhenti, dan Alt Shift V untuk perintah suara.';

/**
 * Feedback for something the visitor asked for. On phones the screen reader reads it from the
 * live region (so there are never two voices); elsewhere Nexa speaks it.
 *
 * @returns {Promise<unknown>}
 */
function respond(text) {
    if (isTouchDevice) {
        announce(text);

        return new Promise((resolve) => window.setTimeout(resolve, 1200));
    }

    return speak(text);
}

export function initAccessibility() {
    applyVisualSettings();
    bindToolbar();
    bindReadButtons();
    bindShortcuts();
    bindNumberKeys();
    adaptForTouch();
    turnOffVoiceModeOnPlainSignIn();
    readOnLoadInVoiceMode();
}

/**
 * Voice mode stays on in this browser once it was switched on (it is saved). Signing in with the
 * normal form instead of the voice-guided pop-up means the visitor does not want the voice
 * guidance, so it is switched off; it can be switched on again with "Mode suara" in the "Tampilan & suara" panel.
 */
function turnOffVoiceModeOnPlainSignIn() {
    document.querySelectorAll('[data-plain-sign-in]').forEach((form) => {
        form.addEventListener('submit', () => {
            settings.voiceMode = false;
            saveSettings();
        });
    });
}

/**
 * Phones: hide the keyboard-based page guides from screen readers (they talk about number keys and
 * Ctrl), and show the large "Bicara" button for spoken navigation while voice mode is on.
 */
function adaptForTouch() {
    if (!isTouchDevice) {
        return;
    }

    document.querySelectorAll('[data-voice-guide]').forEach((guide) => guide.setAttribute('hidden', ''));
    document.querySelectorAll('[aria-keyshortcuts]').forEach((link) => link.removeAttribute('aria-keyshortcuts'));
    document.querySelector('[data-voice-fab]')?.addEventListener('click', runVoiceCommand);
    updateVoiceButton();
}

function updateVoiceButton() {
    const button = document.querySelector('[data-voice-fab]');

    if (!button || !isTouchDevice) {
        return;
    }

    const show = Boolean(settings.voiceMode) && canListen;
    button.hidden = !show;
    document.body.classList.toggle('pb-28', show);
}

function applyVisualSettings() {
    document.documentElement.style.setProperty('--font-scale', String(settings.fontScale));
    document.documentElement.classList.toggle('high-contrast', Boolean(settings.highContrast));

    document.querySelectorAll('[data-a11y-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(Boolean(settings[button.dataset.a11yToggle])));
    });

    const voiceModeState = document.querySelector('[data-voice-mode-state]');

    if (voiceModeState) {
        voiceModeState.textContent = settings.voiceMode ? 'Aktif' : 'Nonaktif';
    }

    const fontValue = document.querySelector('[data-a11y-font-value]');

    if (fontValue) {
        fontValue.textContent = `${Math.round(settings.fontScale * 100)}%`;
    }

    const rate = document.querySelector('[data-a11y-rate]');

    if (rate) {
        rate.value = String(settings.rate);
    }
}

function changeFontScale(step) {
    settings.fontScale = Math.min(1.75, Math.max(0.875, Math.round((settings.fontScale + step) * 1000) / 1000));
    saveSettings();
    applyVisualSettings();
    announce(`Ukuran teks ${Math.round(settings.fontScale * 100)} persen.`);
}

function toggleSetting(name) {
    settings[name] = !settings[name];
    saveSettings();
    applyVisualSettings();

    const labels = { highContrast: 'Kontras tinggi', voiceMode: 'Mode suara' };
    const message = `${labels[name]} ${settings[name] ? 'aktif' : 'nonaktif'}.`;

    updateVoiceButton();

    if (name === 'voiceMode' && settings.voiceMode && isTouchDevice) {
        announce(`${message} Tombol Bicara muncul di bagian bawah layar. Ketuk, lalu ucapkan nama menu.`);

        return;
    }

    announce(message);

    if (name === 'voiceMode' && settings.voiceMode) {
        speak(`${message} Jawaban Nexa dan pesan penting akan dibacakan otomatis. Ucapkan bantuan setelah menekan tombol perintah suara untuk daftar perintah.`);
    }
}

export function readPage() {
    const main = document.getElementById('main');

    if (!main) {
        return;
    }

    const selection = window.getSelection()?.toString().trim();

    speak(selection || readableText(main), { element: selection ? null : main });
}

function bindToolbar() {
    document.querySelector('[data-a11y-read-page]')?.addEventListener('click', readPage);
    document.querySelector('[data-a11y-stop]')?.addEventListener('click', stopSpeaking);
    document.querySelector('[data-a11y-font-up]')?.addEventListener('click', () => changeFontScale(0.125));
    document.querySelector('[data-a11y-font-down]')?.addEventListener('click', () => changeFontScale(-0.125));
    document.querySelector('[data-a11y-command]')?.addEventListener('click', runVoiceCommand);

    document.querySelectorAll('[data-a11y-toggle]').forEach((button) => {
        button.addEventListener('click', () => toggleSetting(button.dataset.a11yToggle));
    });

    document.querySelector('[data-a11y-rate]')?.addEventListener('change', (event) => {
        settings.rate = Number(event.target.value);
        saveSettings();
        speak('Kecepatan suara diubah.');
    });

    if (!canSpeak) {
        document.querySelectorAll('[data-requires-speech]').forEach((element) => element.setAttribute('hidden', ''));
    }

    if (!canListen) {
        document.querySelectorAll('[data-requires-listen]').forEach((element) => {
            element.setAttribute('aria-disabled', 'true');
            element.setAttribute('title', 'Browser ini belum mendukung pengenalan suara. Gunakan Chrome atau Edge.');
        });
    }
}

/**
 * Buttons that read one section: <button data-read-target="#id">.
 */
function bindReadButtons() {
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-read-target]');

        if (!button) {
            return;
        }

        const target = document.querySelector(button.dataset.readTarget);

        if (target) {
            speak(readableText(target), { element: target });
        }
    });
}

function bindShortcuts() {
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            stopSpeaking();
        }

        if (!event.altKey || !event.shiftKey) {
            return;
        }

        const actions = { KeyB: readPage, KeyS: stopSpeaking, KeyV: runVoiceCommand };
        const action = actions[event.code];

        if (action) {
            event.preventDefault();
            action();
        }
    });
}

/**
 * Spoken guide for the current page: an explicit [data-voice-guide] text when the page has one,
 * otherwise its heading and description.
 */
function pageGuide() {
    const explicit = document.querySelector('[data-voice-guide]')?.textContent.trim();
    const flash = document.querySelector('[data-flash]')?.textContent.trim() ?? '';
    const hasNumberKeys = document.querySelector('[data-voice-key]') !== null;

    let guide = explicit;

    if (!guide) {
        const heading = document.querySelector('#main h1')?.textContent.trim() ?? document.title;
        const description = document.querySelector('#main h1 + p')?.textContent.trim() ?? '';
        guide = `Halaman ${heading}. ${description}`;
    }

    const keys = hasNumberKeys
        ? ' Tekan Ctrl untuk mengulang panduan, tekan 0 untuk kembali ke dasbor, atau Alt Shift B untuk membacakan seluruh halaman.'
        : ' Tekan Ctrl untuk mengulang panduan, atau Alt Shift B untuk membacakan seluruh halaman.';

    return `${flash} ${guide}${explicit ? '' : keys}`.replace(/\s+/g, ' ').trim();
}

/**
 * Read the page guide and move focus straight to the page's main action, so pressing Enter
 * works even while the guide is still being read.
 */
function speakPageGuide() {
    document.querySelector('[data-voice-focus]')?.focus();

    return speak(pageGuide());
}

/**
 * In voice mode, read the page guide on load. Browsers block speech on a fresh page until the
 * visitor presses something, so the guide then plays on the first key (Ctrl, as the voice guide
 * tells them) or tap. Guest pages are handled by the voice-guided pop-up instead.
 */
function readOnLoadInVoiceMode() {
    if (!settings.voiceMode || !canSpeak || isTouchDevice || document.querySelector('[data-voice-guide-dialog]')) {
        return;
    }

    // Ctrl on its own repeats the guide at any time, also while typing in a field.
    onCtrlAlone(document, () => {
        if (!document.querySelector('dialog[open]')) {
            speakPageGuide();
        }
    });

    speakPageGuide().then((result) => {
        if (result !== 'blocked') {
            return;
        }

        const retry = (event) => {
            // Ctrl is handled by the repeat handler above; digits navigate.
            if (event.type === 'keydown' && (event.altKey || event.key === 'Control' || /^[0-9]$/.test(event.key))) {
                return;
            }

            document.removeEventListener('keydown', retry, true);
            document.removeEventListener('click', retry, true);
            speakPageGuide();
        };

        document.addEventListener('keydown', retry, true);
        document.addEventListener('click', retry, true);
    });
}

/**
 * In voice mode, number keys open menu items (links with data-voice-key) and 9 repeats the guide.
 * Ignored while typing in a field.
 */
function bindNumberKeys() {
    document.addEventListener('keydown', (event) => {
        if (!settings.voiceMode || !/^[0-9]$/.test(event.key) || event.ctrlKey || event.altKey || event.metaKey) {
            return;
        }

        if (event.target.closest('input, textarea, select, [contenteditable="true"], dialog')) {
            return;
        }

        if (event.key === '9') {
            event.preventDefault();
            speakPageGuide();

            return;
        }

        const link = document.querySelector(`[data-voice-key="${event.key}"]`);

        if (!link) {
            return;
        }

        event.preventDefault();
        speak(`Membuka ${link.textContent.replace(/\s+\d\s*$/, '').trim()}. Tunggu sebentar, lalu tekan Ctrl untuk mendengarkan panduannya.`).then(() => {
            window.location.href = link.href;
        });
    });
}

export async function runVoiceCommand() {
    if (!canListen) {
        const message = listenErrorMessage(new Error('unsupported'));
        announce(message);

        if (!isTouchDevice) {
            speak(message);
        }

        return;
    }

    const status = document.querySelector('[data-a11y-command-status]');
    const setStatus = (text) => {
        if (status) {
            status.textContent = text;
        }
    };

    setStatus('Mendengarkan perintah...');

    // On phones a spoken cue would be picked up by the microphone, so vibrate instead.
    if (isTouchDevice) {
        vibrate();
        setFabListening(true);
    } else {
        announce('Mendengarkan perintah. Silakan bicara.');
    }

    let heard;

    try {
        heard = await listenOnce();
    } catch (error) {
        setFabListening(false);
        const message = listenErrorMessage(error);
        setStatus(message);
        respond(message);

        return;
    }

    setFabListening(false);
    setStatus(heard ? `Perintah: "${heard}"` : '');
    handleCommand(heard);
}

function setFabListening(listening) {
    const button = document.querySelector('[data-voice-fab]');
    const label = button?.querySelector('[data-voice-fab-label]');

    if (!button || !label) {
        return;
    }

    button.setAttribute('aria-pressed', String(listening));
    label.textContent = listening ? 'Mendengarkan...' : 'Bicara';
}

function handleCommand(heard) {
    if (!heard) {
        respond('Perintah tidak terdengar. Coba lagi.');

        return;
    }

    if (heard.includes('berhenti') || heard.includes('stop') || heard.includes('diam')) {
        stopSpeaking();

        return;
    }

    if (heard.includes('bantuan') || heard.includes('tolong') || heard.includes('perintah apa')) {
        respond(HELP_TEXT);

        return;
    }

    if (heard.includes('baca')) {
        readPage();

        return;
    }

    if (heard.includes('perbesar') || heard.includes('besarkan')) {
        changeFontScale(0.125);
        respond('Teks diperbesar.');

        return;
    }

    if (heard.includes('perkecil') || heard.includes('kecilkan')) {
        changeFontScale(-0.125);
        respond('Teks diperkecil.');

        return;
    }

    // "buka tampilan dan suara", "pengaturan", "kecepatan suara", "tutup tampilan"
    if (/tampilan|pengaturan|setelan|kecepatan suara|ukuran teks/.test(heard)) {
        const button = document.querySelector('[data-disclosure="a11y-panel"]');
        const open = !/tutup|sembunyi/.test(heard);

        if (button && (button.getAttribute('aria-expanded') === 'true') !== open) {
            button.click();
        }

        if (open) {
            document.querySelector('#a11y-panel button, #a11y-panel select')?.focus();
        }

        respond(open ? 'Panel tampilan dan suara dibuka. Di sini ada kontras tinggi, ukuran teks, dan kecepatan suara.' : 'Panel tampilan dan suara ditutup.');

        return;
    }

    // "nyalakan mode suara" / "matikan mode suara" (only after signing in; guests use the pop-up).
    if (heard.includes('mode suara')) {
        const turnOn = !/matikan|nonaktif|mati/.test(heard);

        if (!document.querySelector('[data-a11y-toggle="voiceMode"]')) {
            if (turnOn) {
                document.querySelector('[data-voice-guide-start]')?.click();
            } else {
                settings.voiceMode = false;
                saveSettings();
                respond('Mode suara nonaktif.');
            }

            return;
        }

        if (Boolean(settings.voiceMode) !== turnOn) {
            toggleSetting('voiceMode');
        } else {
            respond(`Mode suara sudah ${turnOn ? 'aktif' : 'nonaktif'}.`);
        }

        return;
    }

    if (heard.includes('kontras')) {
        toggleSetting('highContrast');
        respond(`Kontras tinggi ${settings.highContrast ? 'aktif' : 'nonaktif'}.`);

        return;
    }

    const command = NAV_COMMANDS.find(({ keywords }) => keywords.some((keyword) => heard.includes(keyword)));
    const link = command ? document.querySelector(`[data-voice-nav="${command.target}"]`) : null;

    if (link) {
        respond(`Membuka ${link.textContent.replace(/\s+\d\s*$/, '').trim()}.`).then(() => {
            window.location.href = link.href;
        });

        return;
    }

    // Let the current page handle its own commands (for example the chat page).
    const handled = !document.dispatchEvent(new CustomEvent('matoa:voice-command', { detail: heard, cancelable: true }));

    if (!handled) {
        respond(`Maaf, perintah "${heard}" tidak dikenali. Ucapkan bantuan untuk daftar perintah.`);
    }
}

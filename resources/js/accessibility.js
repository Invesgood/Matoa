import {
    announce,
    canListen,
    canSpeak,
    listenErrorMessage,
    listenOnce,
    readableText,
    saveSettings,
    settings,
    speak,
    stopSpeaking,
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
    { keywords: ['masuk', 'login'], target: 'login' },
];

const HELP_TEXT =
    'Perintah suara yang bisa kamu ucapkan: bacakan halaman, berhenti, dasbor, asesmen, konsultasi, informasi karier, bandingkan jurusan, rujukan guru BK, perbesar teks, perkecil teks, kontras tinggi, dan bantuan. ' +
    'Pintasan keyboard: Alt Shift B untuk membacakan halaman, Alt Shift S untuk berhenti, dan Alt Shift V untuk perintah suara.';

export function initAccessibility() {
    applyVisualSettings();
    bindToolbar();
    bindReadButtons();
    bindShortcuts();
    readOnLoadInVoiceMode();
}

function applyVisualSettings() {
    document.documentElement.style.setProperty('--font-scale', String(settings.fontScale));
    document.documentElement.classList.toggle('high-contrast', Boolean(settings.highContrast));

    document.querySelectorAll('[data-a11y-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(Boolean(settings[button.dataset.a11yToggle])));
    });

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

    announce(message);

    if (name === 'voiceMode' && settings.voiceMode) {
        speak(`${message} Jawaban Matoa dan pesan penting akan dibacakan otomatis. Ucapkan bantuan setelah menekan tombol perintah suara untuk daftar perintah.`);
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
 * In voice mode, read the page title and any flash message on load. Browsers may block speech
 * until the first interaction, so fall back to reading on the first key press or click.
 */
function readOnLoadInVoiceMode() {
    if (!settings.voiceMode || !canSpeak) {
        return;
    }

    const heading = document.querySelector('#main h1')?.textContent.trim() ?? document.title;
    const flash = document.querySelector('[data-flash]')?.textContent.trim() ?? '';
    const intro = `Halaman ${heading}. ${flash} Tekan Alt Shift B untuk membacakan seluruh halaman, atau Alt Shift V untuk perintah suara.`;

    speak(intro).then((result) => {
        if (result !== 'blocked') {
            return;
        }

        const retry = (event) => {
            if (event.type === 'keydown' && event.altKey) {
                return;
            }

            document.removeEventListener('keydown', retry, true);
            document.removeEventListener('click', retry, true);
            speak(intro);
        };

        document.addEventListener('keydown', retry, true);
        document.addEventListener('click', retry, true);
    });
}

export async function runVoiceCommand() {
    if (!canListen) {
        const message = listenErrorMessage(new Error('unsupported'));
        announce(message);
        speak(message);

        return;
    }

    const status = document.querySelector('[data-a11y-command-status]');
    const setStatus = (text) => {
        if (status) {
            status.textContent = text;
        }
    };

    setStatus('Mendengarkan perintah...');
    announce('Mendengarkan perintah. Silakan bicara.');

    let heard;

    try {
        heard = await listenOnce();
    } catch (error) {
        const message = listenErrorMessage(error);
        setStatus(message);
        speak(message);

        return;
    }

    setStatus(heard ? `Perintah: "${heard}"` : '');
    handleCommand(heard);
}

function handleCommand(heard) {
    if (!heard) {
        speak('Perintah tidak terdengar. Coba lagi.');

        return;
    }

    if (heard.includes('berhenti') || heard.includes('stop') || heard.includes('diam')) {
        stopSpeaking();

        return;
    }

    if (heard.includes('bantuan') || heard.includes('tolong') || heard.includes('perintah apa')) {
        speak(HELP_TEXT);

        return;
    }

    if (heard.includes('baca')) {
        readPage();

        return;
    }

    if (heard.includes('perbesar') || heard.includes('besarkan')) {
        changeFontScale(0.125);
        speak('Teks diperbesar.');

        return;
    }

    if (heard.includes('perkecil') || heard.includes('kecilkan')) {
        changeFontScale(-0.125);
        speak('Teks diperkecil.');

        return;
    }

    if (heard.includes('kontras')) {
        toggleSetting('highContrast');
        speak(`Kontras tinggi ${settings.highContrast ? 'aktif' : 'nonaktif'}.`);

        return;
    }

    const command = NAV_COMMANDS.find(({ keywords }) => keywords.some((keyword) => heard.includes(keyword)));
    const link = command ? document.querySelector(`[data-voice-nav="${command.target}"]`) : null;

    if (link) {
        speak(`Membuka ${link.textContent.trim()}.`).then(() => {
            window.location.href = link.href;
        });

        return;
    }

    // Let the current page handle its own commands (for example the chat page).
    const handled = !document.dispatchEvent(new CustomEvent('matoa:voice-command', { detail: heard, cancelable: true }));

    if (!handled) {
        speak(`Maaf, perintah "${heard}" tidak dikenali. Ucapkan bantuan untuk daftar perintah.`);
    }
}

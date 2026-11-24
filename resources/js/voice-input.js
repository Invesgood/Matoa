import { announce, isTouchDevice, listenErrorMessage, listenOnce, settings, speak, vibrate } from './speech';

/**
 * Speech-to-text for form fields (name, class, email). Passwords are never dictated, because
 * people nearby would hear them.
 */

const DIGITS = { nol: '0', kosong: '0', satu: '1', dua: '2', tiga: '3', empat: '4', lima: '5', enam: '6', tujuh: '7', delapan: '8', sembilan: '9' };

const GRADES = [
    [/^(kelas\s+)?(dua belas|12|xii)\b/, 'XII'],
    [/^(kelas\s+)?(sebelas|satu satu|11|xi)\b/, 'XI'],
    [/^(kelas\s+)?(sepuluh|10|x)\b/, 'X'],
];

/** "rani putri" → "Rani Putri" */
export function normalizeName(text) {
    return text
        .trim()
        .replace(/\s+/g, ' ')
        .replace(/[.,!?]+$/, '')
        .split(' ')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
        .join(' ');
}

/** "dua belas ipa dua" → "XII IPA 2" */
export function normalizeClassName(text) {
    let rest = text.trim().toLowerCase().replace(/[.,!?]+$/, '').replace(/\s+/g, ' ');
    let grade = '';

    for (const [pattern, roman] of GRADES) {
        if (pattern.test(rest)) {
            grade = roman;
            rest = rest.replace(pattern, '').trim();
            break;
        }
    }

    const words = rest
        .split(' ')
        .filter(Boolean)
        .map((word) => DIGITS[word] ?? word)
        .map((word) => (/^[a-z]{1,4}$/.test(word) ? word.toUpperCase() : word.charAt(0).toUpperCase() + word.slice(1)));

    return [grade, ...words].filter(Boolean).join(' ');
}

/** "rani at gmail titik com" → "rani@gmail.com" */
export function normalizeEmail(text) {
    return text
        .trim()
        .toLowerCase()
        .replace(/[,!?]+/g, ' ')
        .replace(/\b(et|at|add|ad)\b/g, ' @ ')
        .replace(/\b(titik|dot|tik)\b/g, ' . ')
        .replace(/\b(garis bawah|underscore|underskor)\b/g, ' _ ')
        .replace(/\b(tanda hubung|strip|minus|dash)\b/g, ' - ')
        .replace(/\b(nol|kosong|satu|dua|tiga|empat|lima|enam|tujuh|delapan|sembilan)\b/g, (word) => DIGITS[word])
        .replace(/\s+/g, '')
        .replace(/\.$/, '');
}

/** Spell an email out loud: "r a n i, at, g m a i l, titik, c o m". */
export function spellEmail(email) {
    const names = { '@': 'at', '.': 'titik', _: 'garis bawah', '-': 'strip' };

    return email
        .split(/([@._-])/)
        .filter(Boolean)
        .map((part) => names[part] ?? part.split('').join(' '))
        .join(', ');
}

export const NORMALIZERS = { name: normalizeName, class: normalizeClassName, email: normalizeEmail };

/**
 * Listen once and turn the speech into a field value of the given kind.
 *
 * @returns {Promise<{ value: string, feedback: string }>}
 */
export async function dictateValue(kind) {
    if (isTouchDevice) {
        vibrate();
    }

    const heard = await listenOnce();

    if (!heard) {
        throw new Error('no-speech');
    }

    const value = NORMALIZERS[kind](heard);
    const feedback = kind === 'email' ? `Terdengar: ${value}. Dieja: ${spellEmail(value)}.` : `Terdengar: ${value}.`;

    return { value, feedback };
}

/**
 * Mic buttons next to fields: <button data-dictate="input-id" data-dictate-kind="name|class|email">.
 */
export function initVoiceInput() {
    document.querySelectorAll('[data-dictate]').forEach((button) => {
        const input = document.getElementById(button.dataset.dictate);
        const status = document.getElementById(`${button.dataset.dictate}-dictate`);

        if (!input) {
            return;
        }

        const report = (message) => {
            if (status) {
                status.textContent = message;
            }

            announce(message);

            if (settings.voiceMode && !isTouchDevice) {
                speak(message);
            }
        };

        button.addEventListener('click', async () => {
            button.setAttribute('aria-pressed', 'true');

            if (status) {
                status.textContent = 'Mendengarkan... silakan bicara.';
            }

            try {
                const { value, feedback } = await dictateValue(button.dataset.dictateKind);
                input.value = value;
                input.dispatchEvent(new Event('input', { bubbles: true }));
                report(`${feedback} Ubah dengan mengetik jika ada yang salah.`);
            } catch (error) {
                report(listenErrorMessage(error));
            } finally {
                button.setAttribute('aria-pressed', 'false');
                input.focus();
            }
        });
    });
}

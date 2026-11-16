/**
 * Thin wrapper around the Web Speech API (text-to-speech and speech recognition) in Indonesian.
 */
const LANG = 'id-ID';
const SETTINGS_KEY = 'matoa-a11y';

export const settings = loadSettings();

function loadSettings() {
    const defaults = { fontScale: 1, highContrast: false, voiceMode: false, rate: 1 };

    try {
        return { ...defaults, ...JSON.parse(localStorage.getItem(SETTINGS_KEY) ?? '{}') };
    } catch {
        return defaults;
    }
}

export function saveSettings() {
    try {
        localStorage.setItem(SETTINGS_KEY, JSON.stringify(settings));
    } catch {
        // Storage can be unavailable (private mode); settings then last for this page only.
    }
}

export const canSpeak = 'speechSynthesis' in window;

const Recognition = window.SpeechRecognition ?? window.webkitSpeechRecognition;

export const canListen = Boolean(Recognition);

let highlighted = null;

function pickVoice() {
    const voices = window.speechSynthesis.getVoices();

    return voices.find((voice) => voice.lang === LANG) ?? voices.find((voice) => voice.lang?.startsWith('id')) ?? null;
}

if (canSpeak) {
    // Some browsers load voices asynchronously; touching the list early warms it up.
    window.speechSynthesis.getVoices();
}

/**
 * Speak text aloud. Resolves when finished, cancelled, or blocked by the browser.
 *
 * @param {string} text
 * @param {{ element?: HTMLElement|null, interrupt?: boolean }} options
 * @returns {Promise<'done'|'blocked'|'interrupted'|'unsupported'>}
 */
export function speak(text, { element = null, interrupt = true } = {}) {
    if (!canSpeak) {
        return Promise.resolve('unsupported');
    }

    const content = text.replace(/\s+/g, ' ').trim();

    if (content === '') {
        return Promise.resolve('done');
    }

    // Chrome drops an utterance queued right after cancel(), so wait a moment when
    // something was still being spoken.
    const wasBusy = window.speechSynthesis.speaking || window.speechSynthesis.pending;

    if (interrupt) {
        stopSpeaking();
    }

    // Chrome can leave the synthesiser paused after a while; resume() wakes it up.
    window.speechSynthesis.resume();

    return new Promise((resolve) => {
        // Long texts are split into sentences; Chrome stops very long utterances part-way.
        const chunks = content.match(/[^.!?\n]+[.!?]*\s*/g) ?? [content];
        let index = 0;

        setHighlight(element);

        const next = () => {
            if (index >= chunks.length) {
                setHighlight(null);
                resolve('done');

                return;
            }

            const utterance = new SpeechSynthesisUtterance(chunks[index++]);
            utterance.lang = LANG;
            utterance.rate = Number(settings.rate) || 1;
            utterance.voice = pickVoice();
            utterance.onend = next;
            utterance.onerror = (event) => {
                setHighlight(null);

                if (event.error === 'not-allowed') {
                    resolve('blocked');
                } else if (event.error === 'interrupted' || event.error === 'canceled') {
                    resolve('interrupted');
                } else {
                    resolve('done');
                }
            };

            window.speechSynthesis.speak(utterance);
        };

        if (interrupt && wasBusy) {
            window.setTimeout(next, 120);
        } else {
            next();
        }
    });
}

export function stopSpeaking() {
    if (canSpeak) {
        window.speechSynthesis.cancel();
    }

    setHighlight(null);
}

function setHighlight(element) {
    highlighted?.classList.remove('is-speaking');
    highlighted = element;
    highlighted?.classList.add('is-speaking');
}

/**
 * Listen for a single spoken phrase.
 *
 * @returns {Promise<string>} the recognised text, lower-cased
 */
export function listenOnce() {
    return new Promise((resolve, reject) => {
        if (!canListen) {
            reject(new Error('unsupported'));

            return;
        }

        stopSpeaking();

        const recognition = new Recognition();
        recognition.lang = LANG;
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;

        let heard = '';

        recognition.onresult = (event) => {
            heard = event.results[0][0].transcript;
        };
        recognition.onerror = (event) => reject(new Error(event.error));
        recognition.onend = () => resolve(heard.trim().toLowerCase());

        recognition.start();
    });
}

/**
 * Explain a recognition failure in words a user can act on.
 *
 * @param {Error} error
 */
export function listenErrorMessage(error) {
    switch (error.message) {
        case 'unsupported':
            return 'Browser ini belum mendukung pengenalan suara. Gunakan Google Chrome atau Microsoft Edge terbaru.';
        case 'not-allowed':
        case 'service-not-allowed':
            return 'Izin mikrofon ditolak. Izinkan akses mikrofon untuk situs ini di pengaturan browser.';
        case 'no-speech':
            return 'Suara tidak terdengar. Coba lagi dan bicara setelah bunyi atau pesan mendengarkan.';
        case 'network':
            return 'Pengenalan suara membutuhkan koneksi internet. Periksa koneksimu.';
        default:
            return 'Suara tidak dapat dikenali. Coba lagi.';
    }
}

/**
 * Text of an element suitable for reading aloud, skipping hidden and opted-out parts.
 *
 * @param {HTMLElement} root
 */
export function readableText(root) {
    const clone = root.cloneNode(true);

    clone
        .querySelectorAll('[data-no-read], [aria-hidden="true"], script, style, template, .sr-skip-read, [hidden]')
        .forEach((node) => node.remove());

    clone.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach((input) => {
        if (input.checked) {
            input.replaceWith(document.createTextNode(' (dipilih) '));
        }
    });

    clone.querySelectorAll('li, p, h1, h2, h3, h4, dt, dd, td, th, legend, label, button, a').forEach((node) => {
        node.append(document.createTextNode('. '));
    });

    return clone.textContent.replace(/(\.\s*){2,}/g, '. ').replace(/\s+/g, ' ').trim();
}

/**
 * Send a message to the polite live region so screen readers announce it too.
 *
 * @param {string} message
 */
export function announce(message) {
    const region = document.getElementById('a11y-announcer');

    if (region) {
        region.textContent = '';
        window.setTimeout(() => {
            region.textContent = message;
        }, 50);
    }
}

/**
 * Call `callback` when the Ctrl key is pressed and released on its own (not as part of a
 * shortcut such as Ctrl+C). Used everywhere in voice mode as "repeat the instructions".
 *
 * @param {EventTarget} target
 * @param {() => void} callback
 */
export function onCtrlAlone(target, callback) {
    let alone = false;

    target.addEventListener('keydown', (event) => {
        alone = event.key === 'Control' && !event.shiftKey && !event.altKey && !event.metaKey;
    }, true);

    target.addEventListener('keyup', (event) => {
        if (event.key === 'Control' && alone) {
            alone = false;
            callback(event);
        }
    }, true);
}

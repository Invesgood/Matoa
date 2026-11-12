import { announce, canListen, listenErrorMessage, listenOnce, speak, stopSpeaking } from './speech';

/**
 * Guided voice mode for the interest assessment: reads each unanswered statement, listens for
 * the answer, and ticks the matching radio button. Designed for students who are blind.
 */
const ANSWER_WORDS = [
    { value: '2', words: ['sangat', 'dua', '2', 'ya', 'iya', 'sesuai sekali'] },
    { value: '1', words: ['agak', 'satu', '1', 'lumayan', 'sedikit', 'kadang'] },
    { value: '0', words: ['tidak', 'nol', '0', 'bukan', 'enggak', 'nggak', 'gak'] },
];

export function initAssessmentVoice() {
    const startButton = document.querySelector('[data-assessment-voice-start]');

    if (!startButton) {
        return;
    }

    const stopButton = document.querySelector('[data-assessment-voice-stop]');
    const status = document.querySelector('[data-assessment-voice-status]');
    const form = startButton.closest('form') ?? document.querySelector('[data-assessment-form]');
    let running = false;

    const setStatus = (text) => {
        status.textContent = text;
    };

    const stop = () => {
        running = false;
        stopSpeaking();
        startButton.hidden = false;
        stopButton.hidden = true;
        setStatus('Mode isi dengan suara dihentikan.');
    };

    /**
     * Map a spoken answer to a score. "Tidak" is checked first so "tidak sesuai" never counts as agreement.
     */
    const matchAnswer = (heard) => {
        const tokens = heard.split(/\s+/);
        const says = (word) => (word.includes(' ') ? heard.includes(word) : tokens.includes(word));

        for (const value of ['0', '1', '2']) {
            if (ANSWER_WORDS.find((answer) => answer.value === value).words.some(says)) {
                return value;
            }
        }

        return null;
    };

    const askQuestion = async (fieldset) => {
        const number = fieldset.dataset.question;
        const statement = fieldset.querySelector('[data-statement]').textContent.trim();

        fieldset.scrollIntoView({ behavior: 'smooth', block: 'center' });

        for (let attempt = 0; attempt < 3 && running; attempt++) {
            const prompt = attempt === 0
                ? `Nomor ${number}. ${statement} Jawab: tidak, agak, atau sangat.`
                : 'Ulangi jawabanmu: tidak, agak, atau sangat. Ucapkan lewati untuk melompati, atau berhenti untuk keluar.';

            await speak(prompt, { element: fieldset });

            if (!running) {
                return 'stopped';
            }

            setStatus(`Nomor ${number}: mendengarkan jawaban...`);

            let heard = '';

            try {
                heard = await listenOnce();
            } catch (error) {
                if (error.message !== 'no-speech') {
                    const message = listenErrorMessage(error);
                    setStatus(message);
                    await speak(message);

                    return 'stopped';
                }
            }

            if (heard.includes('berhenti') || heard.includes('stop')) {
                return 'stopped';
            }

            if (heard.includes('lewat')) {
                return 'skipped';
            }

            if (heard.includes('ulang')) {
                attempt = -1;

                continue;
            }

            const value = matchAnswer(heard);

            if (value !== null) {
                const radio = fieldset.querySelector(`input[value="${value}"]`);
                radio.checked = true;
                radio.dispatchEvent(new Event('change', { bubbles: true }));

                const label = radio.closest('label').textContent.trim();
                setStatus(`Nomor ${number}: ${label}`);
                await speak(`Tercatat: ${label}.`);

                return 'answered';
            }
        }

        return 'skipped';
    };

    startButton.addEventListener('click', async () => {
        if (!canListen) {
            const message = listenErrorMessage(new Error('unsupported'));
            setStatus(message);
            speak(message);

            return;
        }

        running = true;
        startButton.hidden = true;
        stopButton.hidden = false;
        stopButton.focus();
        announce('Mode isi dengan suara dimulai.');

        await speak('Mode isi dengan suara dimulai. Saya akan membacakan setiap pernyataan. Jawab dengan kata tidak, agak, atau sangat. Ucapkan lewati untuk melompati pernyataan, ulangi untuk mendengar lagi, atau berhenti untuk keluar.');

        const pending = [...form.querySelectorAll('fieldset[data-question]')].filter(
            (fieldset) => !fieldset.querySelector('input:checked'),
        );

        for (const fieldset of pending) {
            if (!running) {
                return;
            }

            if ((await askQuestion(fieldset)) === 'stopped') {
                stop();

                return;
            }
        }

        if (!running) {
            return;
        }

        running = false;
        startButton.hidden = false;
        stopButton.hidden = true;

        const unanswered = [...form.querySelectorAll('fieldset[data-question]')].filter(
            (fieldset) => !fieldset.querySelector('input:checked'),
        );

        if (unanswered.length === 0) {
            setStatus('Semua pernyataan sudah dijawab.');
            await speak('Semua pernyataan sudah dijawab. Tekan tombol Lihat Hasil Asesmen di bagian bawah, atau ucapkan kirim setelah menekan tombol perintah suara.');
            form.querySelector('[type="submit"]').focus();
        } else {
            const numbers = unanswered.map((fieldset) => fieldset.dataset.question).join(', ');
            setStatus(`Belum dijawab: nomor ${numbers}.`);
            await speak(`Masih ada ${unanswered.length} pernyataan yang belum dijawab, yaitu nomor ${numbers}. Tekan tombol isi dengan suara lagi untuk melanjutkan.`);
        }
    });

    stopButton.addEventListener('click', stop);

    // Progress counter for sighted and screen reader users alike.
    const progress = document.querySelector('[data-assessment-progress]');
    const progressBar = document.querySelector('[data-assessment-progress-bar]');
    const total = form.querySelectorAll('fieldset[data-question]').length;
    const updateProgress = () => {
        const answered = form.querySelectorAll('fieldset[data-question] input:checked').length;
        progress.textContent = `${answered} dari ${total} pernyataan terjawab`;

        if (progressBar) {
            progressBar.style.width = `${(answered / total) * 100}%`;
        }
    };

    form.addEventListener('change', updateProgress);
    updateProgress();

    document.addEventListener('matoa:voice-command', (event) => {
        if (event.detail.includes('kirim') || event.detail.includes('lihat hasil') || event.detail.includes('selesai')) {
            event.preventDefault();
            form.requestSubmit();
        } else if (event.detail.includes('isi dengan suara') || event.detail.includes('mulai')) {
            event.preventDefault();
            startButton.click();
        }
    });
}

import { announce, canListen, listenErrorMessage, listenOnce, settings, speak, stopSpeaking } from './speech';

/**
 * Career chat: sends questions with fetch, renders answers into an aria-live log, supports
 * dictation and reads answers aloud in voice mode.
 */
export function initConsultation() {
    const form = document.querySelector('[data-chat-form]');

    if (!form) {
        return;
    }

    const log = document.querySelector('[data-chat-log]');
    const input = form.querySelector('textarea');
    const sendButton = form.querySelector('[data-chat-send]');
    const micButton = form.querySelector('[data-chat-mic]');
    const status = document.querySelector('[data-chat-status]');
    const errorBox = document.querySelector('[data-chat-error]');
    const template = document.getElementById('chat-message-template');

    const setStatus = (text) => {
        status.textContent = text;
    };

    const showError = (text) => {
        errorBox.textContent = text;
        errorBox.hidden = text === '';
    };

    const appendMessage = (role, { text, html }) => {
        const node = template.content.firstElementChild.cloneNode(true);
        const body = node.querySelector('[data-message-body]');

        node.dataset.role = role;
        node.querySelector('[data-message-author]').textContent = role === 'user' ? 'Kamu' : 'CARIS AI';
        node.classList.add(...(role === 'user' ? ['ml-auto', 'bg-brand', 'text-brand-ink'] : ['bg-card', 'border', 'border-line']));

        if (html) {
            body.innerHTML = html;
        } else {
            body.textContent = text;
        }

        if (role !== 'assistant') {
            node.querySelector('[data-message-actions]').remove();
        } else {
            node.querySelector('[data-message-actions] [data-speak]').dataset.text = text;
        }

        document.querySelector('[data-chat-empty]')?.remove();
        log.append(node);
        node.scrollIntoView({ behavior: 'smooth', block: 'end' });

        return node;
    };

    const send = async (message) => {
        const text = message.trim();

        if (text === '') {
            showError('Tulis atau ucapkan pertanyaanmu terlebih dahulu.');
            input.focus();

            return;
        }

        showError('');
        appendMessage('user', { text });
        input.value = '';
        sendButton.disabled = true;
        form.setAttribute('aria-busy', 'true');
        setStatus('CARIS AI sedang menyiapkan jawaban...');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ message: text }),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(data.message ?? 'Terjadi kesalahan. Coba lagi.');
            }

            appendMessage('assistant', { text: data.answer, html: data.html });
            setStatus('Jawaban diterima.');

            if (settings.voiceMode) {
                speak(`CARIS AI menjawab. ${data.answer}`);
            }
        } catch (error) {
            setStatus('');
            showError(error.message);
            speakIfVoiceMode(error.message);
            input.value = text;
        } finally {
            sendButton.disabled = false;
            form.removeAttribute('aria-busy');
            input.focus();
        }
    };

    const dictate = async ({ autoSend }) => {
        if (!canListen) {
            const message = listenErrorMessage(new Error('unsupported'));
            showError(message);
            speakIfVoiceMode(message);

            return;
        }

        micButton.setAttribute('aria-pressed', 'true');
        setStatus('Mendengarkan... silakan ucapkan pertanyaanmu.');
        announce('Mendengarkan. Silakan ucapkan pertanyaanmu.');

        try {
            const heard = await listenOnce();
            micButton.setAttribute('aria-pressed', 'false');

            if (!heard) {
                setStatus('Suara tidak terdengar. Coba lagi.');
                speakIfVoiceMode('Suara tidak terdengar. Coba lagi.');

                return;
            }

            input.value = heard;

            if (autoSend) {
                send(heard);
            } else {
                setStatus(`Terdengar: "${heard}". Tekan Kirim atau ubah teks terlebih dahulu.`);
                input.focus();
            }
        } catch (error) {
            micButton.setAttribute('aria-pressed', 'false');
            const message = listenErrorMessage(error);
            setStatus('');
            showError(message);
            speakIfVoiceMode(message);
        }
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        send(input.value);
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            send(input.value);
        }
    });

    micButton.addEventListener('click', () => dictate({ autoSend: settings.voiceMode }));

    log.addEventListener('click', (event) => {
        const speakButton = event.target.closest('[data-speak]');

        if (speakButton) {
            speak(speakButton.dataset.text ?? speakButton.closest('article').querySelector('[data-message-body]').textContent, {
                element: speakButton.closest('article'),
            });
        }

        if (event.target.closest('[data-stop]')) {
            stopSpeaking();
        }
    });

    document.querySelectorAll('[data-chat-suggestion]').forEach((button) => {
        button.addEventListener('click', () => send(button.textContent));
    });

    // Voice command "tanya ..." / "kirim ..." from the global command button asks the AI directly.
    document.addEventListener('caris:voice-command', (event) => {
        const match = event.detail.match(/^(tanya|kirim|pertanyaan)\s+(.+)/);

        if (match) {
            event.preventDefault();
            send(match[2]);
        } else if (event.detail.includes('ulangi') || event.detail.includes('jawaban terakhir')) {
            event.preventDefault();
            log.querySelector('article[data-role="assistant"]:last-of-type [data-speak]')?.click();
        }
    });
}

function speakIfVoiceMode(text) {
    if (settings.voiceMode) {
        speak(text);
    }
}

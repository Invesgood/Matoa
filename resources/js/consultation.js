import { announce, canListen, isTouchDevice, listenErrorMessage, listenOnce, settings, speak, stopSpeaking, vibrate } from './speech';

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

    // Long histories scroll inside the chat box; open it at the latest message.
    log.scrollTop = log.scrollHeight;

    const hint = form.querySelector('[data-chat-hint]');
    let statusTimer;

    const setStatus = (text) => {
        window.clearTimeout(statusTimer);
        status.textContent = text;
        hint?.classList.toggle('invisible', text !== '');

        // Short confirmations fade back to the usual hint after a few seconds.
        if (text === 'Jawaban diterima.') {
            statusTimer = window.setTimeout(() => setStatus(''), 4000);
        }
    };

    const showError = (text) => {
        errorBox.textContent = text;
        errorBox.hidden = text === '';
    };

    const typing = document.querySelector('[data-chat-typing]');
    const userInitial = form.dataset.userInitial ?? 'K';

    /**
     * Render a chat bubble from the server-rendered template (an assistant bubble by default).
     */
    const appendMessage = (role, { text, html }) => {
        const node = template.content.firstElementChild.cloneNode(true);
        const body = node.querySelector('[data-message-body]');

        node.dataset.role = role;

        if (role === 'user') {
            const avatar = node.querySelector('[data-message-avatar]');
            const bubble = node.querySelector('[data-message-bubble]');

            node.classList.add('flex-row-reverse');
            avatar.className = 'grid size-9 shrink-0 place-items-center rounded-full bg-accent-soft text-sm font-bold text-accent';
            avatar.textContent = userInitial;
            bubble.classList.remove('rounded-tl-md', 'border', 'border-line', 'bg-card');
            bubble.classList.add('rounded-tr-md', 'bg-brand', 'text-brand-ink');
            node.querySelector('[data-message-author]').textContent = 'Kamu';
            node.querySelector('[data-message-actions]').remove();
        } else {
            node.querySelector('[data-speak]').dataset.text = text;
        }

        if (html) {
            body.innerHTML = html;
        } else {
            body.textContent = text;
        }

        document.querySelector('[data-chat-empty]')?.remove();
        log.append(node);
        log.scrollTo({ top: log.scrollHeight, behavior: 'smooth' });

        return node;
    };

    const setTyping = (isTyping) => {
        if (typing) {
            typing.hidden = !isTyping;
        }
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
        setStatus('Nexa sedang menyiapkan jawaban...');
        setTyping(true);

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

            // On phones the screen reader reads the new answer from the aria-live log.
            if (settings.voiceMode && !isTouchDevice) {
                speak(`Nexa menjawab. ${data.answer}`);
            }
        } catch (error) {
            setStatus('');
            showError(error.message);
            speakIfVoiceMode(error.message);
            input.value = text;
        } finally {
            setTyping(false);
            sendButton.disabled = false;
            form.removeAttribute('aria-busy');
            // Back to the text box for the next question, without scrolling the page.
            input.focus({ preventScroll: true });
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
        if (isTouchDevice) {
            vibrate();
        } else {
            announce('Mendengarkan. Silakan ucapkan pertanyaanmu.');
        }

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
    document.addEventListener('matoa:voice-command', (event) => {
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
    if (settings.voiceMode && !isTouchDevice) {
        speak(text);
    }
}

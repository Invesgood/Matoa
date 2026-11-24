/**
 * Landing page chat demo: guests tap an example question and see a prepared answer, with a short
 * "typing" pause so it feels like a real chat. No AI is called before login.
 */
export function initChatDemo() {
    const demo = document.querySelector('[data-chat-demo]');

    if (!demo) {
        return;
    }

    const log = demo.querySelector('[data-demo-log]');
    const buttons = [...demo.querySelectorAll('[data-demo-question]')];
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const bubble = (who, text) => {
        const node = document.createElement('p');
        const label = document.createElement('span');
        label.className = 'sr-only';
        label.textContent = who === 'user' ? 'Kamu: ' : 'Nexa: ';
        node.className =
            who === 'user'
                ? 'ml-auto w-fit max-w-[85%] rounded-2xl rounded-br-md bg-brand px-4 py-3 text-brand-ink'
                : 'w-fit max-w-[88%] rounded-2xl rounded-bl-md bg-page px-4 py-3';
        node.append(label, document.createTextNode(text));
        log.append(node);
        log.scrollTo({ top: log.scrollHeight, behavior: reduceMotion ? 'auto' : 'smooth' });

        return node;
    };

    const typing = () => {
        const node = document.createElement('p');
        node.className = 'flex w-fit items-center gap-1 rounded-2xl rounded-bl-md bg-page px-4 py-4';
        node.setAttribute('aria-label', 'Nexa sedang mengetik');
        node.innerHTML = '<span class="typing-dot size-2 rounded-full bg-brand"></span>'.repeat(3);
        log.append(node);
        log.scrollTo({ top: log.scrollHeight, behavior: reduceMotion ? 'auto' : 'smooth' });

        return node;
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            buttons.forEach((other) => (other.disabled = true));
            bubble('user', button.textContent.trim());
            const dots = typing();

            window.setTimeout(() => {
                dots.remove();
                bubble('assistant', button.dataset.answer);
                // Each question can be asked once; the rest become available again.
                const hadFocus = document.activeElement === button;
                button.closest('li')?.remove();
                const remaining = buttons.filter((other) => other.isConnected);
                remaining.forEach((other) => (other.disabled = false));

                // Keep keyboard and screen reader users in place: on to the next question, or the sign-up link.
                if (hadFocus || document.activeElement === document.body) {
                    (remaining[0] ?? demo.querySelector('a'))?.focus({ preventScroll: true });
                }
            }, reduceMotion ? 300 : 1200);
        });
    });
}

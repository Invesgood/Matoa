/**
 * Disclosure buttons: <button data-disclosure="target-id" aria-expanded="false">.
 * The target is shown/hidden with the `hidden` attribute, or with the class named in its
 * data-toggle-class attribute (used for the sidebar, which is always visible on desktop).
 */
export function initDisclosures() {
    const buttons = document.querySelectorAll('[data-disclosure]');

    const setOpen = (button, open) => {
        const target = document.getElementById(button.dataset.disclosure);

        if (!target) {
            return;
        }

        button.setAttribute('aria-expanded', String(open));

        if (target.dataset.toggleClass) {
            target.classList.toggle(target.dataset.toggleClass, !open);
        } else {
            target.hidden = !open;
        }
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => setOpen(button, button.getAttribute('aria-expanded') !== 'true'));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        buttons.forEach((button) => {
            if (button.getAttribute('aria-expanded') === 'true') {
                setOpen(button, false);
                button.focus();
            }
        });
    });
}

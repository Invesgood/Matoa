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

/**
 * Mobile: swipe right (finger moves left → right) to go back one page, like a browser back
 * button. Only on touch screens, only for a clear, quick horizontal swipe, and never while
 * typing, scrolling a wide table sideways, or inside an open dialog.
 */
export function initSwipeBack() {
    if (!window.matchMedia('(pointer: coarse)').matches) {
        return;
    }

    let start = null;

    const canScrollSideways = (element) => {
        for (let node = element; node && node !== document.body; node = node.parentElement) {
            const overflowX = getComputedStyle(node).overflowX;

            if ((overflowX === 'auto' || overflowX === 'scroll') && node.scrollWidth > node.clientWidth) {
                return true;
            }
        }

        return false;
    };

    document.addEventListener(
        'touchstart',
        (event) => {
            const target = event.target;
            const blocked =
                event.touches.length !== 1 ||
                target.closest('input, textarea, select, [contenteditable], dialog[open]') ||
                canScrollSideways(target);

            start = blocked ? null : { x: event.touches[0].clientX, y: event.touches[0].clientY, time: Date.now() };
        },
        { passive: true },
    );

    document.addEventListener(
        'touchend',
        (event) => {
            if (!start) {
                return;
            }

            const touch = event.changedTouches[0];
            const deltaX = touch.clientX - start.x;
            const deltaY = Math.abs(touch.clientY - start.y);
            const quick = Date.now() - start.time < 700;
            start = null;

            if (quick && deltaX > 90 && deltaY < 60 && deltaX > deltaY * 2 && window.history.length > 1) {
                window.history.back();
            }
        },
        { passive: true },
    );
}

/**
 * Eye buttons next to password fields: <button data-password-toggle="input-id">. Pressing it shows
 * the password as plain text (and hides it again), with the label telling screen readers which.
 */
export function setPasswordVisible(button, visible) {
    const input = document.getElementById(button.dataset.passwordToggle);

    if (!input) {
        return;
    }

    input.type = visible ? 'text' : 'password';
    const label = visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
    button.setAttribute('aria-pressed', String(visible));
    button.setAttribute('aria-label', label);
    button.title = label;
    button.querySelector('[data-password-show]')?.classList.toggle('hidden', visible);
    button.querySelector('[data-password-hide]')?.classList.toggle('hidden', !visible);
}

export function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            setPasswordVisible(button, button.getAttribute('aria-pressed') !== 'true');
            document.getElementById(button.dataset.passwordToggle)?.focus();
        });
    });

    // Never submit or leave the page with the password still shown as text.
    document.addEventListener('submit', (event) => {
        event.target.querySelectorAll?.('[data-password-toggle][aria-pressed="true"]').forEach((button) => setPasswordVisible(button, false));
    });
}

/**
 * The accessibility toolbar is sticky and its height changes (it wraps on small screens and grows
 * when "Tampilan & suara" opens). Publish its height as --toolbar-h so the sticky top bar and
 * sidebar sit right below it.
 */
export function initStickyToolbar() {
    const toolbar = document.querySelector('[data-sticky-toolbar]');

    if (!toolbar) {
        return;
    }

    const update = () => document.documentElement.style.setProperty('--toolbar-h', `${toolbar.offsetHeight}px`);

    update();
    new ResizeObserver(update).observe(toolbar);
}

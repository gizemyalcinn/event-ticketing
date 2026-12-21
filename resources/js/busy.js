// Busy state for ordinary form posts: once a form is on its way, its submit button shows a
// spinner and stops taking clicks, so a slow server never invites a second order or a
// double-saved event. Forms that handle their own submit (the check-in scanner, a cancelled
// confirm dialog) call preventDefault, and are left alone.

export function initBusyForms() {
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (e.defaultPrevented || form.hasAttribute('data-no-busy')) {
            return;
        }

        const button = e.submitter ?? form.querySelector('[type="submit"]');
        // Disable after this tick: the browser has read the form (and the button's own
        // name and value, which the language switch needs) by then.
        setTimeout(() => {
            form.setAttribute('aria-busy', 'true');
            form.querySelectorAll('[type="submit"]').forEach((b) => { b.disabled = true; });
            button?.classList.add('is-busy');
        });
    });

    // Back button: the browser may restore this page from its cache with the buttons still
    // disabled. Undo the busy state.
    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) {
            return;
        }
        document.querySelectorAll('form[aria-busy="true"]').forEach((form) => {
            form.removeAttribute('aria-busy');
            form.querySelectorAll('[type="submit"]').forEach((b) => { b.disabled = false; });
        });
        document.querySelectorAll('.is-busy').forEach((b) => b.classList.remove('is-busy'));
    });
}

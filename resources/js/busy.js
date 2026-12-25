// Busy state for ordinary form posts: once a form is on its way, its submit button shows a
// spinner and stops taking clicks, so a slow server never invites a second order or a
// double-saved event. Forms that handle their own submit (the check-in scanner, a cancelled
// confirm dialog) call preventDefault, and are left alone.
//
// The spinner never turns forever: after a while the page says that it is taking long, and if
// no answer comes at all (connection lost, "stop" pressed) the buttons work again.

const SLOW_AFTER = 8_000;
const GIVE_UP_AFTER = 60_000; // the free host needs up to a minute to wake up

const timers = new WeakMap();

function release(form) {
    timers.get(form)?.forEach(clearTimeout);
    form.removeAttribute('aria-busy');
    form.querySelectorAll('[type="submit"]').forEach((b) => { b.disabled = false; });
    document.querySelectorAll('.is-busy').forEach((b) => b.classList.remove('is-busy'));
    form.querySelector('.busy-note')?.remove();
}

function note(form, text) {
    let line = form.querySelector('.busy-note');
    if (!line) {
        line = document.createElement('p');
        line.className = 'busy-note';
        line.setAttribute('role', 'status');
        form.append(line);
    }
    line.textContent = text;
}

export function initBusyForms() {
    const { busySlow, busyFailed } = document.body.dataset;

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

        timers.set(form, [
            setTimeout(() => note(form, busySlow), SLOW_AFTER),
            setTimeout(() => { release(form); note(form, busyFailed); }, GIVE_UP_AFTER),
        ]);
    });

    // Back button: the browser may restore this page from its cache with the buttons still
    // disabled. Undo the busy state.
    window.addEventListener('pageshow', (e) => {
        if (e.persisted) {
            document.querySelectorAll('form[aria-busy="true"]').forEach(release);
        }
    });
}

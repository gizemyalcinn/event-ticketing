// Our own dropdown list on top of each native <select class="form-select">.
//
// The open list of a native <select> is drawn by the browser and the operating system, so the
// page's colours and cursor never reach it. Here the native select stays in the form (it still
// holds and submits the value, and works without JavaScript), but on a mouse-driven screen it is
// hidden and a "select-only combobox" (WAI-ARIA Authoring Practices) is drawn in its place.
// Touch screens keep the native select: the phone's own picker is easier to use than any list.

const MOUSE_SCREEN = window.matchMedia('(hover: hover) and (pointer: fine)');
let uid = 0;

export function initPickers(root = document) {
    if (!MOUSE_SCREEN.matches) {
        return;
    }

    root.querySelectorAll('select.form-select').forEach((select) => {
        if (!select.multiple && select.size <= 1 && !select.dataset.picker) {
            enhance(select);
        }
    });
}

function enhance(select) {
    select.dataset.picker = 'on';
    const id = `picker-${++uid}`;

    const wrap = document.createElement('div');
    wrap.className = 'picker';
    select.before(wrap);
    wrap.append(select);

    // The native select stays under the box: the form posts it, and the browser can still point
    // a "please choose" bubble at it. It is out of the tab order and hidden from screen readers.
    select.classList.add('picker-native');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');

    const box = document.createElement('div');
    box.id = `${id}-box`;
    box.className = 'form-select picker-box';
    box.tabIndex = select.disabled ? -1 : 0;
    box.setAttribute('role', 'combobox');
    box.setAttribute('aria-haspopup', 'listbox');
    box.setAttribute('aria-expanded', 'false');
    box.setAttribute('aria-controls', `${id}-list`);
    const value = document.createElement('span');
    value.className = 'picker-value';
    box.append(value);

    const list = document.createElement('div');
    list.id = `${id}-list`;
    list.className = 'picker-list';
    list.setAttribute('role', 'listbox');
    list.tabIndex = -1;
    list.hidden = true;

    // Name both from the select's own <label>.
    const label = select.labels?.[0];
    if (label) {
        label.id ||= `${id}-label`;
        box.setAttribute('aria-labelledby', label.id);
        list.setAttribute('aria-labelledby', label.id);
    }

    for (const attr of ['aria-describedby', 'aria-invalid']) {
        if (select.hasAttribute(attr)) {
            box.setAttribute(attr, select.getAttribute(attr));
        }
    }
    if (select.required) {
        box.setAttribute('aria-required', 'true');
    }
    if (select.disabled) {
        box.setAttribute('aria-disabled', 'true');
        box.classList.add('disabled');
    }
    box.classList.toggle('is-invalid', select.classList.contains('is-invalid'));

    // Build one row per <option>, with <optgroup> labels as headings.
    const options = [];
    const addOption = (option, parent) => {
        // A disabled, empty option ("Choose a venue") is a placeholder for the box, not a row.
        if (option.disabled && option.value === '') {
            return;
        }
        const row = document.createElement('div');
        row.id = `${id}-opt-${options.length}`;
        row.className = 'picker-option';
        row.setAttribute('role', 'option');
        row.textContent = option.textContent.trim();
        if (option.disabled) {
            row.setAttribute('aria-disabled', 'true');
        }
        row._option = option;
        options.push(row);
        parent.append(row);
    };

    for (const child of select.children) {
        if (child.tagName === 'OPTGROUP') {
            const group = document.createElement('div');
            group.setAttribute('role', 'group');
            const heading = document.createElement('div');
            heading.id = `${id}-group-${list.children.length}`;
            heading.className = 'picker-group';
            heading.setAttribute('role', 'presentation');
            heading.textContent = child.label;
            group.setAttribute('aria-labelledby', heading.id);
            group.append(heading);
            [...child.children].forEach((option) => addOption(option, group));
            list.append(group);
        } else {
            addOption(child, list);
        }
    }

    wrap.append(box, list);

    let active = -1;
    let typed = '';
    let typedTimer;

    const isOpen = () => !list.hidden;
    const usable = (i) => options[i] && !options[i].hasAttribute('aria-disabled');

    function render() {
        const chosen = select.selectedOptions[0];
        value.textContent = chosen ? chosen.textContent.trim() : '';
        box.classList.toggle('is-placeholder', !chosen || (chosen.disabled && chosen.value === ''));
        options.forEach((row) => row.setAttribute('aria-selected', String(row._option === chosen)));
    }

    function setActive(i) {
        options[active]?.classList.remove('is-active');
        active = i;
        const row = options[active];
        if (!row) {
            box.removeAttribute('aria-activedescendant');
            return;
        }
        row.classList.add('is-active');
        box.setAttribute('aria-activedescendant', row.id);

        // Scroll the list only, never the page (scrollIntoView would move both).
        const top = row.offsetTop;
        const bottom = top + row.offsetHeight;
        if (top < list.scrollTop) {
            list.scrollTop = top - 4;
        } else if (bottom > list.scrollTop + list.clientHeight) {
            list.scrollTop = bottom - list.clientHeight + 4;
        }
    }

    // The next usable row from `from` in `step` direction, staying put at the ends.
    function step(from, by) {
        let i = from;
        for (let n = 0; n < options.length; n++) {
            const next = i + by;
            if (next < 0 || next >= options.length) {
                break;
            }
            i = next;
            if (usable(i)) {
                return i;
            }
        }
        return usable(from) ? from : i;
    }

    function first() { return step(-1, 1); }
    function last() { return step(options.length, -1); }

    function open(at) {
        if (select.disabled || isOpen()) {
            return;
        }
        list.hidden = false;
        box.setAttribute('aria-expanded', 'true');

        // Open downwards unless there is no room below and more room above, and never past the
        // edge of the window: the list's height shrinks to the room it has.
        list.classList.remove('picker-list--up');
        list.style.maxHeight = '';
        const rect = box.getBoundingClientRect();
        const below = window.innerHeight - rect.bottom - 12;
        const above = rect.top - 12;
        const up = list.offsetHeight > below && above > below;
        list.classList.toggle('picker-list--up', up);
        list.style.maxHeight = `${Math.max(Math.min(list.offsetHeight, up ? above : below), 120)}px`;

        const current = options.findIndex((row) => row._option === select.selectedOptions[0]);
        setActive(at ?? (usable(current) ? current : first()));
    }

    function close() {
        if (!isOpen()) {
            return;
        }
        list.hidden = true;
        box.setAttribute('aria-expanded', 'false');
        setActive(-1);
    }

    function choose(i) {
        if (!usable(i)) {
            return;
        }
        const option = options[i]._option;
        if (!option.selected) {
            option.selected = true;
            select.dispatchEvent(new Event('input', { bubbles: true }));
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
        render();
    }

    // Type the first letters of an option to jump to it (Turkish-aware lower case).
    function typeAhead(char) {
        clearTimeout(typedTimer);
        typedTimer = setTimeout(() => { typed = ''; }, 600);
        typed += char.toLocaleLowerCase('tr');

        const start = typed.length === 1 ? active + 1 : Math.max(active, 0);
        for (let n = 0; n < options.length; n++) {
            const i = (start + n) % options.length;
            if (usable(i) && options[i].textContent.toLocaleLowerCase('tr').startsWith(typed)) {
                return i;
            }
        }
        return -1;
    }

    box.addEventListener('keydown', (e) => {
        const key = e.key;

        if (!isOpen()) {
            if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(key)) {
                e.preventDefault();
                open();
            } else if (key === 'Home' || key === 'End') {
                e.preventDefault();
                open(key === 'Home' ? first() : last());
            } else if (key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
                open();
                const hit = typeAhead(key);
                if (hit >= 0) {
                    setActive(hit);
                }
            }
            return;
        }

        if (key === 'ArrowUp' && e.altKey) {
            e.preventDefault();
            choose(active);
            close();
        } else if (key === 'ArrowDown') {
            e.preventDefault();
            setActive(step(active, 1));
        } else if (key === 'ArrowUp') {
            e.preventDefault();
            setActive(step(active, -1));
        } else if (key === 'Home' || key === 'End') {
            e.preventDefault();
            setActive(key === 'Home' ? first() : last());
        } else if (key === 'PageDown' || key === 'PageUp') {
            e.preventDefault();
            let i = active;
            for (let n = 0; n < 10; n++) {
                i = step(i, key === 'PageDown' ? 1 : -1);
            }
            setActive(i);
        } else if (key === 'Enter' || (key === ' ' && typed === '')) {
            e.preventDefault();
            choose(active);
            close();
        } else if (key === 'Escape') {
            e.preventDefault();
            close();
        } else if (key === 'Tab') {
            // Like a native select: leaving the list keeps the highlighted row.
            choose(active);
            close();
        } else if (key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
            e.preventDefault();
            const hit = typeAhead(key);
            if (hit >= 0) {
                setActive(hit);
            }
        }
    });

    box.addEventListener('click', () => {
        if (isOpen()) {
            close();
        } else {
            open();
        }
    });

    // Keep focus on the box while the mouse works in the list (rows, scrollbar).
    list.addEventListener('mousedown', (e) => e.preventDefault());
    list.addEventListener('mousemove', (e) => {
        const i = options.indexOf(e.target.closest('.picker-option'));
        if (i !== active && usable(i)) {
            setActive(i);
        }
    });
    list.addEventListener('click', (e) => {
        const i = options.indexOf(e.target.closest('.picker-option'));
        if (usable(i)) {
            choose(i);
            close();
            box.focus();
        }
    });

    box.addEventListener('blur', close);
    document.addEventListener('pointerdown', (e) => {
        if (!wrap.contains(e.target)) {
            close();
        }
    });

    // The label (for="…") and the browser's "please choose" step both focus the native select.
    select.addEventListener('focus', () => box.focus());
    select.addEventListener('invalid', () => box.classList.add('is-invalid'));
    select.addEventListener('change', render);
    select.form?.addEventListener('reset', () => setTimeout(render));

    render();
}

// <form data-confirm="Are you sure?">: ask before sending. In a file rather than an inline
// onsubmit, because the site's Content-Security-Policy blocks inline scripts.

export function initConfirmForms() {
    document.addEventListener('submit', (e) => {
        const question = e.target.dataset.confirm;
        if (question && !window.confirm(question)) {
            e.preventDefault();
        }
    });
}

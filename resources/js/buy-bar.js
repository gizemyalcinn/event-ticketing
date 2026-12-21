// The phone's buy bar on an event page: hidden while the ticket list's own order button is
// on screen (two identical calls to action at once would be noise), shown again otherwise.

export function initBuyBar() {
    const bar = document.querySelector('[data-buy-bar]');
    const target = document.querySelector('.order-actions') ?? document.getElementById('types-title');
    if (!bar || !target || !('IntersectionObserver' in window)) {
        return;
    }

    new IntersectionObserver(([entry]) => {
        bar.classList.toggle('is-hidden', entry.isIntersecting || entry.boundingClientRect.top < 0);
    }).observe(target);
}

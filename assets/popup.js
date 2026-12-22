/** Public dialog: wait for the image, open once, and restore focus on close. No tracking or persistence. */
(function () {
    'use strict';
    const dialog = document.getElementById('lbp-popup');
    if (!dialog || typeof dialog.showModal !== 'function') return;
    const image = dialog.querySelector('img');
    const close = dialog.querySelector('.lbp-close');
    if (!image || !close) return;
    let timer;
    let waiting = true;
    let previousFocus;
    // Start the timer only after a usable image has loaded.
    function open() {
        if (!waiting) return;
        waiting = false;
        if (!image.naturalWidth) return;
        previousFocus = document.activeElement;
        try { dialog.showModal(); } catch (error) { return; }
        const seconds = Number(dialog.dataset.duration);
        if (Number.isFinite(seconds) && seconds >= 1 && seconds <= 300) {
            timer = window.setTimeout(function () { if (dialog.open) dialog.close(); }, seconds * 1000);
        }
    }
    close.addEventListener('click', function () { if (dialog.open) dialog.close(); });
    dialog.addEventListener('click', function (event) { if (event.target === dialog && dialog.open) dialog.close(); });
    // Native Escape also emits close, so cleanup is shared.
    dialog.addEventListener('close', function () {
        window.clearTimeout(timer);
        if (previousFocus && previousFocus.isConnected && typeof previousFocus.focus === 'function') previousFocus.focus();
    });
    image.addEventListener('load', open, { once: true });
    image.addEventListener('error', function () { waiting = false; }, { once: true });
    if (image.complete) open();
})();

/** Administration: native media picker and local UI state. No network requests beyond WordPress media. */
(function ($) {
    'use strict';
    // Reuse the WordPress media frame instead of creating duplicate handlers.
    let frame;
    const image = document.getElementById('lbp-image');
    const preview = document.getElementById('lbp-preview');
    if (!image || !preview) return;
    $('#lbp-pick').on('click', function () {
        if (!frame) {
            frame = wp.media({ library: { type: 'image' }, multiple: false });
            frame.on('select', function () {
                // Selection can be empty if the media state changed.
                const selected = frame.state().get('selection').first();
                if (!selected) return;
                const attachment = selected.toJSON();
                if (!['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif'].includes(attachment.mime)) return;
                image.value = String(attachment.id);
                preview.replaceChildren();
                const img = document.createElement('img');
                img.src = (attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url);
                img.alt = attachment.alt || '';
                preview.appendChild(img);
            });
        }
        frame.open();
    });
    $('#lbp-remove').on('click', function () { image.value = '0'; preview.replaceChildren(); });
    const mode = document.getElementById('lbp-mode');
    const seconds = document.getElementById('lbp-seconds');
    // Keep the saved duration even when the manual mode is selected.
    function sync() { seconds.readOnly = mode.value === 'manual'; }
    mode.addEventListener('change', sync); sync();
    $('#lbp-search').on('input', function () {
        const query = this.value.toLocaleLowerCase();
        $('#lbp-pages label').each(function () { this.hidden = !this.textContent.toLocaleLowerCase().includes(query); });
    });
})(jQuery);

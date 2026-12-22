(function ($) {
    'use strict';
    let frame;
    const image = document.getElementById('lbp-image');
    const preview = document.getElementById('lbp-preview');
    if (!image || !preview) return;
    $('#lbp-pick').on('click', function () {
        if (!frame) {
            frame = wp.media({ library: { type: 'image' }, multiple: false });
            frame.on('select', function () {
                const attachment = frame.state().get('selection').first().toJSON();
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
    function sync() { seconds.readOnly = mode.value === 'manual'; }
    mode.addEventListener('change', sync); sync();
    $('#lbp-search').on('input', function () {
        const query = this.value.toLocaleLowerCase();
        $('#lbp-pages label').each(function () { this.hidden = !this.textContent.toLocaleLowerCase().includes(query); });
    });
})(jQuery);

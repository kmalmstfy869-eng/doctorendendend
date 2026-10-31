/* صفحة اختيار تصميم الروشتة: نافذة معاينة (بدون أي مكتبة خارجية) */
(function () {
    'use strict';

    var dialog = document.getElementById('rx-preview-dialog');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    var img = document.getElementById('rx-preview-img');
    var title = document.getElementById('rx-preview-title');
    var input = document.getElementById('rx-preview-input');
    var choose = document.getElementById('rx-preview-choose');

    var IMG_BASE = '/images/prescriptions/';

    function openPreview(btn) {
        var src = btn.getAttribute('data-src') || '';
        var key = btn.getAttribute('data-key') || '';
        var url;

        try {
            url = new URL(src, window.location.href);
        } catch (e) {
            return;
        }

        /* أمان: صور من نفس الموقع ومن فولدر المعاينات بس، واسم قالب بسيط */
        if (
            url.origin !== window.location.origin ||
            url.pathname.indexOf(IMG_BASE) !== 0 ||
            !/^[a-z0-9_-]{1,32}$/.test(key)
        ) {
            return;
        }

        img.src = url.href;
        img.alt = btn.getAttribute('data-label') || '';
        title.textContent = btn.getAttribute('data-label') || '';
        input.value = key;
        choose.disabled = btn.getAttribute('data-current') === '1';

        dialog.showModal();
    }

    document.addEventListener('click', function (event) {
        var opener = event.target.closest('[data-rx-open]');

        if (opener) {
            openPreview(opener);
            return;
        }

        if (event.target.closest('[data-rx-close]')) {
            dialog.close();
            return;
        }

        /* الضغط على الخلفية المعتمة يقفل النافذة */
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('close', function () {
        img.removeAttribute('src');
    });
})();

(function () {
    'use strict';
    var ACTIONS = ['openSidebar', 'closeSidebar', 'toggleDark', 'showToast'];

    document.addEventListener('click', function (e) {
        var el = e.target && e.target.closest ? e.target.closest('[data-action]') : null;
        if (!el) { return; }
        var name = el.getAttribute('data-action');
        if (ACTIONS.indexOf(name) === -1 || typeof window[name] !== 'function') { return; }
        if (el.hasAttribute('data-stop')) { e.preventDefault(); e.stopPropagation(); }
        window[name](el.getAttribute('data-arg'));
    }, true);

    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (f && f.hasAttribute && f.hasAttribute('data-confirm') && !window.confirm(f.getAttribute('data-confirm'))) {
            e.preventDefault();
        }
    }, true);

    document.addEventListener('change', function (e) {
        var t = e.target;
        if (t && t.hasAttribute && t.hasAttribute('data-autosubmit') && t.form) { t.form.submit(); }
    });

    document.addEventListener('input', function (e) {
        var t = e.target;
        if (t && t.hasAttribute && t.hasAttribute('data-lowercase')) { t.value = t.value.toLowerCase(); }
    });

    document.addEventListener('alpine:init', function () {
        if (!window.Alpine) { return; }
        window.Alpine.data('busyForm', function () {
            return { busy: false, markBusy: function (e) { if (!e.defaultPrevented) { this.busy = true; } } };
        });
    });
})();
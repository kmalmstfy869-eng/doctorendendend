(function () {
    'use strict';

    var DURATION = 2800;
    var toast = null;
    var bar = null;
    var timer = null;

    function build() {
        toast = document.createElement('div');
        toast.className = 'jd-toast';
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');

        toast.innerHTML =
            '<span class="jd-toast-icon"><i class="fa-solid fa-eye"></i></span>' +
            '<div class="jd-toast-body">' +
                '<strong>للعرض فقط</strong>' +
                '<span>هذه معاينة لصفحة الوظيفة كما تظهر للزوار، والأزرار غير مفعّلة هنا.</span>' +
            '</div>' +
            '<span class="jd-toast-bar"></span>';

        document.body.appendChild(toast);
        bar = toast.querySelector('.jd-toast-bar');
    }

    function show() {
        if (!toast) { build(); }

        bar.classList.remove('run');
        void bar.offsetWidth;
        bar.classList.add('run');

        toast.classList.add('is-visible');

        clearTimeout(timer);
        timer = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, DURATION);
    }

    function shake(btn) {
        btn.classList.remove('jd-shake');
        void btn.offsetWidth;
        btn.classList.add('jd-shake');
    }

    document.addEventListener('animationend', function (e) {
        if (e.target.classList && e.target.classList.contains('jd-shake')) {
            e.target.classList.remove('jd-shake');
        }
    });

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-view-only]');
        if (!btn) { return; }

        e.preventDefault();
        e.stopPropagation();

        shake(btn);
        show();
    }, true);
})();

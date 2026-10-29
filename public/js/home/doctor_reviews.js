document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('medReviewForm');
    if (!form || form.tagName !== 'FORM') return;

    const wrap     = form.querySelector('.med-star-rating');
    const btns     = Array.from(wrap.querySelectorAll('button[data-rating]'));
    const input    = document.getElementById('medRatingValue');
    const label    = document.getElementById('medRatingLabel');
    const alertBox = document.getElementById('medReviewAlert');
    const names    = { 1: 'ضعيف', 2: 'مقبول', 3: 'جيد', 4: 'جيد جدًا', 5: 'ممتاز' };
    const hasServerError = alertBox && alertBox.dataset.hasServerError === '1';
    let current = parseInt(input.value, 10) || 0;

    function paint(n) {
        btns.forEach(function (b) {
            b.classList.toggle('is-active', parseInt(b.dataset.rating, 10) <= n);
        });
    }

    function setLabel(n) {
        label.textContent = n ? n + ' من 5 — ' + names[n] : 'اختر التقييم';
    }

    function showError(msg) {
        alertBox.textContent = msg;
        alertBox.hidden = false;
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        alertBox.focus({ preventScroll: true });
    }

    btns.forEach(function (b) {
        const n = parseInt(b.dataset.rating, 10);

        b.addEventListener('mouseenter', function () { paint(n); setLabel(n); });
        b.addEventListener('focus',      function () { paint(n); setLabel(n); });

        b.addEventListener('click', function () {
            current = n;
            input.value = n;
            btns.forEach(function (x) {
                x.setAttribute('aria-pressed', parseInt(x.dataset.rating, 10) === n ? 'true' : 'false');
            });
            paint(n);
            setLabel(n);
            if (!hasServerError) alertBox.hidden = true;
        });
    });

    wrap.addEventListener('mouseleave', function () { paint(current); setLabel(current); });
    wrap.addEventListener('focusout',   function () { paint(current); setLabel(current); });

    form.addEventListener('submit', function (e) {
        if (!input.value) {
            e.preventDefault();
            showError('من فضلك اختر عدد النجوم أولاً.');
        }
    });

    paint(current);
    setLabel(current);

    if (hasServerError) {
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

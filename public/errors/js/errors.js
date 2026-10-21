/*!
 * Error Pages System — progressive enhancement only.
 * Pages are fully functional with JavaScript disabled.
 */
(function () {
    'use strict';

    // 1) "Back" button: reveal only when a same-origin previous page exists.
    var back = document.querySelectorAll('[data-error-back]');
    var hasSameOriginReferrer = false;
    try {
        hasSameOriginReferrer = !!document.referrer &&
            new URL(document.referrer).origin === window.location.origin &&
            document.referrer !== window.location.href;
    } catch (e) { /* ignore */ }

    if (hasSameOriginReferrer && window.history.length > 1) {
        back.forEach(function (el) {
            el.hidden = false;
            el.addEventListener('click', function (event) {
                event.preventDefault();
                window.history.back();
            });
        });
    }

    // 2) Retry-After countdown (429 / 503). Disables retry until it reaches zero.
    var counter = document.querySelector('[data-error-countdown]');
    if (counter) {
        var remaining = parseInt(counter.getAttribute('data-error-countdown'), 10) || 0;
        var retry = document.querySelectorAll('[data-error-retry]');
        var setDisabled = function (state) {
            retry.forEach(function (el) {
                el.setAttribute('aria-disabled', state ? 'true' : 'false');
                el.classList.toggle('error-btn--disabled', state);
            });
        };
        if (remaining > 0) {
            setDisabled(true);
            var timer = window.setInterval(function () {
                remaining -= 1;
                counter.textContent = String(Math.max(remaining, 0));
                if (remaining <= 0) {
                    window.clearInterval(timer);
                    setDisabled(false);
                }
            }, 1000);
        }
    }
})();

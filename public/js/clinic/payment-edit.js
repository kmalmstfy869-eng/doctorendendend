(function () {
    var modal = document.querySelector('[data-pay-edit-modal]');
    if (!modal) return;

    var form = modal.querySelector('[data-pay-edit-form]');
    var input = modal.querySelector('[name="amount"]');
    var errBox = modal.querySelector('[data-pay-edit-error]');
    var nameBox = modal.querySelector('[data-pay-edit-name]');
    var submit = modal.querySelector('[data-pay-edit-submit]');
    var token = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var url = '';
    var busy = false;

    function showError(msg) {
        errBox.textContent = msg;
        errBox.classList.remove('hidden');
    }

    function clearError() {
        errBox.textContent = '';
        errBox.classList.add('hidden');
    }

    function openModal() {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        setTimeout(function () { input.focus(); input.select(); }, 30);
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        busy = false;
        submit.disabled = false;
    }

    document.addEventListener('click', function (e) {
        var opener = e.target.closest('[data-pay-edit]');
        if (opener) {
            url = opener.getAttribute('data-url') || '';
            nameBox.textContent = opener.getAttribute('data-title') || '';
            input.value = opener.getAttribute('data-amount') || '';
            clearError();
            openModal();
            return;
        }

        if (e.target.closest('[data-pay-edit-close]') || e.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (busy || !url) return;

        clearError();
        busy = true;
        submit.disabled = true;

        fetch(url, {
            method: 'PUT',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ amount: String(input.value).trim() })
        })
            .then(function (res) {
                return res.json().catch(function () { return {}; }).then(function (data) {
                    return { ok: res.ok, status: res.status, data: data };
                });
            })
            .then(function (r) {
                if (r.ok) {
                    window.location.reload();
                    return;
                }

                var msg = 'حصلت مشكلة، حاول تاني.';

                if (r.status === 422 && r.data.errors && r.data.errors.amount) {
                    msg = r.data.errors.amount[0];
                } else if (r.status === 403) {
                    msg = 'غير مسموح لك بتعديل هذه الحركة.';
                } else if (r.status === 404) {
                    msg = 'الحركة غير موجودة.';
                } else if (r.status === 419) {
                    msg = 'انتهت الجلسة، حدّث الصفحة وحاول تاني.';
                } else if (r.status === 429) {
                    msg = 'محاولات كتير، استنى شوية وحاول تاني.';
                }

                showError(msg);
                busy = false;
                submit.disabled = false;
            })
            .catch(function () {
                showError('تعذر الاتصال، تأكد من الإنترنت وحاول تاني.');
                busy = false;
                submit.disabled = false;
            });
    });
})();

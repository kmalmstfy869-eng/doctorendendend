document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('specialtyFilterForm');
    const search = document.getElementById('doctorSearch');
    const city = document.getElementById('cityFilter');
    const sort = document.getElementById('sortDoctors');
    const results = document.getElementById('doctorsResults');
    const count = document.getElementById('resultCount');
    const clearBtn = document.getElementById('clearFilters');

    if (!form || !search || !city || !sort || !results || !count) return;

    const baseUrl = results.dataset.url;
    let timer = null;
    let controller = null;

    form.addEventListener('submit', e => {
        e.preventDefault();
        load();
    });

    function buildParams(page) {
        const p = new URLSearchParams();
        const q = search.value.trim();
        if (q) p.set('q', q);
        if (city.value) p.set('area', city.value);
        if (sort.value && sort.value !== 'default') p.set('sort', sort.value);
        if (page && /^\d+$/.test(page) && page !== '1') p.set('page', page);
        return p;
    }

    async function load(page = null) {
        const qs = buildParams(page).toString();
        const url = baseUrl + (qs ? '?' + qs : '');

        controller?.abort();
        controller = new AbortController();
        results.style.opacity = '.5';
        results.setAttribute('aria-busy', 'true');

        try {
            const res = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
                cache: 'no-store',
                signal: controller.signal,
            });

            if (!res.ok) throw new Error('HTTP ' + res.status);

            const data = await res.json();
            if (typeof data.html !== 'string') throw new Error('Bad response');

            results.innerHTML = data.html;
            count.textContent = String(Number(data.count) || 0);
            history.replaceState(null, '', url);
        } catch (e) {
            if (e.name !== 'AbortError') console.error(e);
        } finally {
            results.style.opacity = '1';
            results.removeAttribute('aria-busy');
        }
    }

    search.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => load(), 300);
    });

    [city, sort].forEach(el => el.addEventListener('change', () => load()));

    clearBtn?.addEventListener('click', () => {
        search.value = '';
        city.value = '';
        sort.value = 'default';
        load();
    });

    results.addEventListener('click', e => {
        const a = e.target.closest('.pagination a, a[href*="page="]');
        if (!a) return;

        let page;
        try {
            const u = new URL(a.href, location.origin);
            if (u.origin !== location.origin) return;
            page = u.searchParams.get('page');
        } catch {
            return;
        }

        e.preventDefault();
        load(page);
        window.scrollTo({ top: results.offsetTop - 120, behavior: 'smooth' });
    });
});

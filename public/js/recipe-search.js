(() => {
    'use strict';
    const form = document.getElementById('recipe-filter');
    const results = document.getElementById('recipe-results');
    const status = document.getElementById('recipe-search-status');
    if (!form || !results || !status || !window.fetch || !window.AbortController) return;
    let timer, active, generation = 0;
    const fields = ['q', 'category', 'ingredient'];
    function urlFromForm() {
        const url = new URL(form.action, window.location.href);
        for (const name of fields) {
            const value = form.elements[name].value.trim();
            if (value) url.searchParams.set(name, value);
        }
        return url;
    }
    function syncForm(url) {
        for (const name of fields) form.elements[name].value = url.searchParams.get(name) || '';
    }
    async function load(url, historyMode = 'replace') {
        clearTimeout(timer);
        const requestId = ++generation;
        if (active) active.abort();
        active = new AbortController();
        results.setAttribute('aria-busy', 'true');
        status.textContent = 'Finding recipes…';
        try {
            const response = await fetch(url, {
                headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json, text/html'},
                signal: active.signal, credentials: 'same-origin', cache: 'no-store'
            });
            if (!response.ok) throw new Error('Request failed');
            if (!(response.headers.get('content-type') || '').includes('text/html')) throw new Error('Unexpected response');
            const html = await response.text();
            if (requestId !== generation) return;
            results.innerHTML = html;
            status.textContent = 'Results updated.';
            if (historyMode === 'push') history.pushState(null, '', url);
            else if (historyMode === 'replace') history.replaceState(null, '', url);
        } catch (error) {
            if (error.name !== 'AbortError' && requestId === generation) status.textContent = 'Unable to update results. Check your connection and try again.';
        } finally {
            if (requestId === generation) results.setAttribute('aria-busy', 'false');
        }
    }
    function schedule() {
        clearTimeout(timer);
        if (active) active.abort();
        generation++;
        timer = setTimeout(() => load(urlFromForm()), 300);
    }
    form.addEventListener('submit', e => { e.preventDefault(); load(urlFromForm()); });
    for (const name of ['q', 'ingredient']) form.elements[name].addEventListener('input', schedule);
    form.elements.category.addEventListener('change', () => load(urlFromForm(), 'push'));
    document.getElementById('recipe-reset').addEventListener('click', e => {
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        e.preventDefault(); const url = new URL(form.action); syncForm(url); load(url, 'push');
    });
    results.addEventListener('click', e => {
        const link = e.target.closest('.pagination a');
        if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        e.preventDefault(); load(new URL(link.href), 'push');
    });
    window.addEventListener('popstate', () => {
        const url = new URL(location.href); syncForm(url); load(url, 'none');
    });
})();

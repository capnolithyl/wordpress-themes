/* Native archive links are the fallback. Fetch the server-rendered results, not a limited client-side subset. */
(() => {
    let request = null;
    const current = () => document.querySelector('main[data-md-archive]');
    const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    async function navigate(url, options = {}) {
        const main = current();
        if (!main) { location.assign(url); return; }
        if (request) request.abort();
        const controller = new AbortController();
        request = controller;
        const section = main.querySelector('.archive-main');
        const results = main.querySelector('[data-md-results]');
        section?.setAttribute('aria-busy', 'true');
        results?.classList.add('md-results-loading');
        try {
            const response = await fetch(url, { credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'text/html' } });
            if (!response.ok || new URL(response.url).origin !== location.origin) throw new Error('Archive response unavailable');
            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            const next = doc.querySelector('main[data-md-archive]');
            if (!next || next.dataset.mdArchive !== main.dataset.mdArchive) throw new Error('Archive response mismatch');
            const nextSection = next.querySelector('.archive-main');
            if (!section || !nextSection) throw new Error('Missing archive content');
            if (controller.signal.aborted) return;
            // Preserve the navigation/header and scroll position while replacing the whole result set.
            const imported = document.importNode(nextSection, true);
            section.replaceWith(imported);
            document.title = doc.title || document.title;
            if (options.history !== false) history.pushState({ meridianArchive: true }, '', response.url);
            const active = imported.querySelector('[data-md-filters] [aria-current="page"]');
            if (options.focus === 'filter') active?.focus({ preventScroll: true });
            if (options.focus === 'pagination') {
                const status = imported.querySelector('.archive-count');
                if (status) { status.tabIndex = -1; status.focus({ preventScroll: true }); }
                imported.scrollIntoView({ behavior: reduced() ? 'instant' : 'smooth', block: 'start' });
            }
            if (!reduced() && imported.querySelector('[data-md-results]')?.animate) {
                imported.querySelector('[data-md-results]').animate([{ opacity: .35, transform: 'translateY(6px)' }, { opacity: 1, transform: 'none' }], { duration: 240, easing: 'ease-out' });
            }
        } catch (error) {
            if (controller.signal.aborted) return;
            location.assign(url);
        } finally {
            if (request === controller) {
                request = null;
                section?.removeAttribute('aria-busy');
                results?.classList.remove('md-results-loading');
            }
        }
    }
    document.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const link = event.target.closest?.('a[href]');
        const main = current();
        if (!link || !main?.contains(link) || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;
        const filter = link.closest('[data-md-filters]');
        const pagination = link.closest('.navigation.pagination');
        if (!filter && !pagination) return;
        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin || !window.fetch || !window.AbortController || !history.pushState) return;
        event.preventDefault();
        if (url.href === location.href && !request) return;
        navigate(url.href, { focus: filter ? 'filter' : 'pagination' });
    });
    window.addEventListener('popstate', () => {
        if (current()) navigate(location.href, { history: false });
    });
})();

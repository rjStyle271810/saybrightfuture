const adminSearchModal = document.getElementById('adminSearchModal');
if (adminSearchModal) {
    const input = document.getElementById('adminSearchQuery');
    const status = adminSearchModal.querySelector('[data-search-status]');
    const results = adminSearchModal.querySelector('[data-search-results]');
    let controller;
    let timer;

    function renderResults(items) {
        results.replaceChildren(...items.map(item => {
            const row = document.createElement('li');
            row.className = 'list-group-item';
            const link = document.createElement('a');
            link.href = item.url;
            link.textContent = item.title;
            const type = document.createElement('small');
            type.className = 'text-muted';
            type.textContent = item.type;
            row.append(link, type);
            return row;
        }));
        status.textContent = items.length ? items.length + ' results' : 'No matching results.';
    }

    async function search(query) {
        const request = new AbortController();
        controller = request;
        status.textContent = 'Searching...';
        try {
            const url = new URL(adminSearchModal.dataset.searchUrl);
            url.searchParams.set('q', query);
            const response = await fetch(url, { signal: request.signal, headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Search failed');
            const items = await response.json();
            if (!request.signal.aborted) renderResults(items);
        } catch (error) {
            if (!request.signal.aborted) status.textContent = 'Search is unavailable. Try again.';
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        controller?.abort();
        results.replaceChildren();
        const query = input.value.trim();
        if (query.length < 2) {
            status.textContent = 'Enter at least two characters.';
            return;
        }
        timer = setTimeout(() => search(query), 250);
    });

    adminSearchModal.addEventListener('shown.bs.modal', () => input.focus());
    document.addEventListener('keydown', event => {
        if ((!event.ctrlKey && !event.metaKey) || event.key.toLowerCase() !== 'k') return;
        if (document.querySelector('.modal.show:not(#adminSearchModal)')) return;
        event.preventDefault();
        bootstrap.Modal.getOrCreateInstance(adminSearchModal).show();
    });
}

(() => {
    const form = document.querySelector('.search-form');
    const input = form?.querySelector('input');
    const results = form?.querySelector('.autocomplete-results');

    if (!form || !input || !results) {
        return;
    }

    let timer;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        const query = input.value.trim();

        if (query.length < 2) {
            results.replaceChildren();
            return;
        }

        timer = setTimeout(async () => {
            const response = await fetch(`${form.dataset.autocompleteUrl}?q=${encodeURIComponent(query)}`);
            if (!response.ok) {
                return;
            }

            results.replaceChildren(...(await response.json()).map(item => {
                const link = document.createElement('a');
                link.href = item.url;
                link.setAttribute('role', 'option');

                const label = document.createElement('strong');
                const meta = document.createElement('small');
                label.textContent = item.label;
                meta.textContent = item.type + (item.artist ? ` · ${item.artist}` : '');
                link.append(label, meta);

                return link;
            }));
        }, 180);
    });

    document.addEventListener('click', event => {
        if (!form.contains(event.target)) {
            results.replaceChildren();
        }
    });
})();

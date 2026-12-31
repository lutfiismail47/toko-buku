document.addEventListener('DOMContentLoaded', () => {
    const searchForms = document.querySelectorAll('form[data-live-search]');

    searchForms.forEach((form) => {
        const input = form.querySelector('input[type="text"], input[type="search"]');
        const targetSelector = form.getAttribute('data-target') || '#live-search-results';
        let timeout = null;

        if (!input) return;

        // Biar nekan Enter nggak reload halaman, langsung trigger fetch
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            clearTimeout(timeout);
            performSearch(form, targetSelector);
        });

        // Jalan otomatis tiap user ngetik (debounce 300ms biar hemat request)
        input.addEventListener('input', () => {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                performSearch(form, targetSelector);
            }, 300);
        });
    });

    async function performSearch(form, targetSelector) {
        const target = document.querySelector(targetSelector);
        if (!target) return;

        const formData = new FormData(form);
        const params = new URLSearchParams(formData).toString();
        const url = `${form.action || window.location.pathname}${params ? '?' + params : ''}`;

        try {
            target.style.opacity = '0.5';
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newTarget = doc.querySelector(targetSelector);

            if (newTarget) {
                target.innerHTML = newTarget.innerHTML;
            }
            window.history.replaceState({}, '', url);
        } catch (err) {
            console.error('Live search error:', err);
        } finally {
            target.style.opacity = '1';
        }
    }
});
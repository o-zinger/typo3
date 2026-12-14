function initIconSearch(container) {
    if (container.dataset.sanSearchInit) return;
    container.dataset.sanSearchInit = '1';

    const search = document.createElement('input');
    search.type = 'text';
    search.placeholder = 'Поиск иконки...';
    search.className = 'form-control san-icon-search';
    search.style.marginBottom = '8px';

    search.addEventListener('input', () => {
        const q = search.value.trim().toLowerCase();
        container.querySelectorAll('.form-wizard-icon-list-item').forEach((item) => {
            const btn = item.querySelector('button[title]');
            const title = btn ? btn.getAttribute('title').toLowerCase() : '';
            item.style.display = title.includes(q) ? '' : 'none';
        });
    });

    container.parentNode.insertBefore(search, container);
}

function scan(root = document) {
    root.querySelectorAll('.t3js-forms-select-single-icons').forEach(initIconSearch);
}


scan();

// FormEngine часто дорисовывает поля через AJAX (новые записи, табы, модальные окна)
const observer = new MutationObserver((mutations) => {
    for (const m of mutations) {
        m.addedNodes.forEach((node) => {
            if (node.nodeType !== 1) return;
            if (node.matches?.('.t3js-forms-select-single-icons')) {
                initIconSearch(node);
            }
            scan(node);
        });
    }
});
observer.observe(document.body, { childList: true, subtree: true });
document.querySelectorAll('form.remove').forEach(form => {
    form.addEventListener('submit', event => {
        const message = form.action.includes('categories')
            ? 'Delete this category? Its products will become uncategorized.'
            : 'Delete this product?';
        if (!window.confirm(message)) event.preventDefault();
    });
});

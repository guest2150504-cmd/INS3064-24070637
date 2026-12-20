'use strict';

// The original PHP forms stay usable even when both jQuery sources fail.
if (window.jQuery) {
    startCatalog(window.jQuery);
} else {
    const local = document.createElement('script');
    local.src = 'js/jquery-3.7.1.min.js';
    local.onload = () => startCatalog(window.jQuery);
    document.head.append(local);
}

function startCatalog($) {
    const $catalog = $('#live-catalog');
    const $input = $('#search-input'), $filter = $('#category-filter');
    const $form = $('#product-form'), dialog = $('#editor')[0];
    const $rows = $('#product-rows'), $error = $('#load-error');
    const token = $('meta[name="csrf-token"]').attr('content');
    const pageSize = 10;
    let page = Number($catalog.data('page')) || 1;
    let products = [], pending = 0, sequence = 0, editing = 0;
    let debounceTimer, noticeTimer, listing, saving = false;

    function request(method, endpoint, data) {
        const headers = {'X-Requested-With': 'XMLHttpRequest'};
        if (method !== 'GET') headers['X-CSRF-Token'] = token;
        pending++;
        $('#busy').prop('hidden', false);
        $catalog.attr('aria-busy', 'true');
        const multipart = data instanceof FormData;
        return $.ajax({
            url: 'api/' + endpoint, method, data, headers, dataType: 'json', timeout: 15000,
            processData: !multipart,
            contentType: multipart ? false : 'application/x-www-form-urlencoded; charset=UTF-8'
        }).always(function () {
            if (--pending === 0) {
                $('#busy').prop('hidden', true);
                $catalog.attr('aria-busy', 'false');
            }
        });
    }

    function message(xhr) {
        if (xhr?.status === 0) return 'Connection interrupted. Check your network and try again.';
        if (xhr?.status >= 500) return 'The server could not finish the request. Please try again.';
        return xhr?.responseJSON?.message || 'Unexpected response. Please try again.';
    }

    function notify(text, failed = false) {
        clearTimeout(noticeTimer);
        const box = $('#notice').stop(true,true).text(text).toggleClass('error', failed)
            .toggleClass('success', !failed).prop('hidden', false).show();
        noticeTimer = setTimeout(() => box.fadeOut(250), failed ? 6500 : 3600);
    }

    function loadError(xhr) {
        $error.prop('hidden', false).find('span').text(message(xhr));
        $error.find('a').toggle(xhr?.status === 401);
        $('#results, #live-pages').prop('hidden', true);
        $('#count').text('–');
    }

    function renderRows() {
        const pages = Math.max(1, Math.ceil(products.length / pageSize));
        page = Math.max(1, Math.min(page, pages));
        $('#count').text(products.length);
        $('#empty').prop('hidden', products.length !== 0);
        $rows.empty();
        const start = (page - 1) * pageSize;
        for (const product of products.slice(start, start + pageSize)) {
            const row = $($('#row-template')[0].content.firstElementChild.cloneNode(true));
            const link = row.find('a').attr('href', '?s=products&a=detail&id=' + Number(product.id));
            link.find('span').text(product.name);
            const image = product.image ? 'uploads/' + encodeURIComponent(product.image) :
                'icons/' + (product.category === 'Lighting' ? 'lamp' : product.category === 'Furniture' ? 'chair' : 'vase') + '.svg';
            link.find('img').attr({src: image, alt: product.image ? product.name : ''});
            row.find('.category').text(product.category || 'Uncategorized');
            row.find('.price').text('$' + Number(product.price).toFixed(2));
            row.data('item', product).appendTo($rows);
        }
        const nav = $('#live-pages').empty();
        if (pages > 1) {
            for (let n = 0; n <= pages + 1; n++) {
                const target = n === 0 ? page-1 : n > pages ? page+1 : n;
                const button = $('<button type="button">').text(n === 0 ? 'Previous' : n > pages ? 'Next' : n);
                button.prop('disabled', target < 1 || target > pages);
                if (n === page) button.attr('aria-current','page');
                button.on('click', function () {
                    page = target;
                    renderRows();
                    document.querySelector('.heading').scrollIntoView({block:'start'});
                }).appendTo(nav);
            }
        }
        const url = new URL(location.href);
        url.search = '';
        if ($input.val()) url.searchParams.set('q', $input.val());
        if ($filter.val()) url.searchParams.set('cat', $filter.val());
        if (page > 1) url.searchParams.set('page', page);
        history.replaceState(null, '', url);
    }

    function cancelSearch() {
        clearTimeout(debounceTimer);
        sequence++;
        if (listing) listing.abort();
    }

    function loadProducts() {
        cancelSearch();
        const current = sequence;
        const filters = {search: $input.val().trim(), category_id: $filter.val() || ''};
        listing = request('GET', 'products', filters)
            .done(function (response) {
                if (current !== sequence) return;
                if (!response?.success || !Array.isArray(response.data) ||
                    response.data.some(p => !p || !p.id || typeof p.name !== 'string' || !Number.isFinite(Number(p.price)))) {
                    return loadError();
                }
                products = response.data;
                $error.prop('hidden', true);
                $('#results, #live-pages').prop('hidden', false);
                renderRows();
            })
            .fail((xhr, status) => {
                if (status !== 'abort' && current === sequence) loadError(xhr);
            });
    }

    function loadCategories() {
        $('#add-product, #category-filter').prop('disabled',true);
        request('GET', 'categories').done(function (response) {
            if (!response?.success || !Array.isArray(response.data) ||
                response.data.some(c => !c || !c.id || typeof c.name !== 'string')) return loadError();
            const selected = $filter.val() || String($filter.data('initial') || '');
            $filter.removeAttr('data-initial').removeData('initial');
            for (const select of [$filter, $form.find('[name=category_id]')]) {
                select.find('option:not(:first)').remove();
                response.data.forEach(c => select.append(new Option(c.name, c.id)));
            }
            $filter.val(selected);
            if (!$filter.val()) $filter.val('');
            $('#add-product, #category-filter').prop('disabled',false);
            loadProducts();
        }).fail(loadError);
    }

    $input.on('input', function () {
        cancelSearch();
        page = 1;
        debounceTimer = setTimeout(loadProducts, 300);
    });
    $filter.on('change', function () { page = 1; loadProducts(); });
    $('#retry').on('click', loadCategories);
    $('#reset').on('click', function () {
        $filter.val('');
        $input.val('').trigger('focus');
        page = 1;
        loadProducts();
    });

    function clearErrors() {
        $form.find('[data-error]').text('');
        $form.find('[aria-invalid]').removeAttr('aria-invalid');
        $form.find('.form-alert').prop('hidden', true);
    }

    function openEditor(item) {
        clearErrors();
        editing = item ? Number(item.id) : 0;
        $form[0].reset();
        $('#editor-title').text(editing ? 'Edit product' : 'Add product');
        $('#keep-image').prop('hidden', !item?.image);
        for (const key of ['name','price','category_id','description']) {
            $form[0].elements[key].value = item?.[key] ?? (key === 'category_id' ? $filter.val() : '');
        }
        dialog.showModal();
    }
    $('#add-product').on('click', () => openEditor());
    $rows.on('click', '.edit', function () { openEditor($(this).closest('tr').data('item')); });
    $('.close').on('click', () => { if (!saving) dialog.close(); });
    dialog.addEventListener('cancel', event => { if (saving) event.preventDefault(); });

    $form.on('submit', function (event) {
        event.preventDefault();
        if (saving) return;
        clearErrors();
        saving = true;
        $('#save').prop('disabled', true).text('Saving…');
        const endpoint = editing ? 'products/' + editing : 'products';
        const alert = $form.find('.form-alert');
        request('POST', endpoint, new FormData(this)).done(function (response) {
            if (!response?.success || !response.data?.id) {
                alert.text(message()).prop('hidden', false);
                return;
            }
            dialog.close();
            notify(response.message);
            cancelSearch();
            if (editing) {
                products = products.map(p => Number(p.id) === editing ? response.data : p);
            } else {
                $input.val('');
                $filter.val('');
                page = 1;
                products.unshift(response.data);
            }
            renderRows();
            loadProducts();
        }).fail(function (xhr) {
            const errors = xhr.responseJSON?.errors || {};
            alert.text(message(xhr)).prop('hidden', false);
            $form.find('[data-error]').each(function () {
                const name = this.dataset.error;
                if (errors[name]) {
                    $(this).text(errors[name]);
                    $form[0].elements[name].setAttribute('aria-invalid','true');
                }
            });
            $form.find('[aria-invalid]').first().trigger('focus');
        }).always(function () {
            saving = false;
            $('#save').prop('disabled', false).text('Save product');
        });
    });

    $rows.on('click', '.delete', function () {
        const row = $(this).closest('tr');
        const product = row.data('item');
        if (!window.confirm('Delete "' + product.name + '"?')) return;
        row.find('button').prop('disabled', true);
        request('DELETE', 'products/' + Number(product.id)).done(function (response) {
            if (!response?.success) {
                row.find('button').prop('disabled', false);
                return notify(message(), true);
            }
            notify(response.message);
            row.fadeOut(220, function () {
                products = products.filter(p => p.id !== product.id);
                row.remove();
                renderRows();
            });
        }).fail(function (xhr) {
            row.find('button').prop('disabled', false);
            notify(message(xhr),true);
        });
    });

    $('#standard-catalog').remove();
    $catalog.prop('hidden', false);
    loadCategories();
}

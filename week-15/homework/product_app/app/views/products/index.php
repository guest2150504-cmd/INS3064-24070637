<div id="standard-catalog">
    <?php require APP.'/views/products/fallback.php'; ?>
</div>
<div id="live-catalog" hidden data-page="<?= h($page) ?>">
    <section class="heading">
        <h1>Products <sup id="count" aria-live="polite">0</sup></h1>
        <button type="button" id="add-product"><span aria-hidden="true">＋</span> Add product</button>
    </section>
    <div id="notice" role="status" hidden></div>
    <div class="filter live-filter">
        <label class="search-box grow">
            <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
            </svg>
            <input id="search-input" type="search" aria-label="Search products" placeholder="Search products by name" value="<?= h($q) ?>" maxlength="200">
        </label>
        <select id="category-filter" aria-label="Filter by category" data-initial="<?= h($cat) ?>">
            <option value="">All categories</option>
        </select>
        <button type="button" id="reset" class="muted">Reset</button>
    </div>
    <div id="load-error" role="alert" class="error" hidden>
        <span></span> <button type="button" id="retry">Retry</button>
        <a href="login">Log in</a>
    </div>
    <div class="panel" id="results">
        <table class="inventory" aria-label="Products">
            <thead><tr><th>Product</th><th>Category</th><th>Price (USD)</th><th>Actions</th></tr></thead>
            <tbody id="product-rows"></tbody>
        </table>
        <p id="empty" hidden>No products match. Try another name or reset the filters.</p>
    </div>
    <nav class="pages" id="live-pages" aria-label="Product pages"></nav>
    <?php require APP.'/views/products/_product_row.php'; ?>

    <dialog id="editor" aria-labelledby="editor-title">
        <form class="form" method="post" enctype="multipart/form-data" id="product-form" novalidate>
            <?php require APP.'/views/token.php'; ?>
            <section><h2 id="editor-title">Add product</h2>
                <button type="button" class="close muted" aria-label="Close form">×</button></section>
            <p class="error form-alert" role="alert" hidden></p>
            <label>Product name<input name="name" required maxlength="200" autofocus placeholder="e.g. Willow lamp"><span data-error="name"></span></label>
            <div class="pair">
                <label>Price (USD)<input type="number" min="0" max="99999999.99" step="0.01" name="price" placeholder="0.00" required><span data-error="price"></span></label>
                <label>Category<select name="category_id" required><option value="">Select category</option></select><span data-error="category_id"></span></label>
            </div>
            <label>Image <small>JPEG, PNG or GIF · 2 MB max</small><input type="file" name="image" accept="image/jpeg,image/png,image/gif"><span data-error="image"></span></label>
            <p id="keep-image" hidden>Leave the file empty to keep the existing image.</p>
            <label>Description<textarea name="description" rows="2" maxlength="3000"></textarea><span data-error="description"></span></label>
            <div class="buttons"><button type="button" class="close muted">Cancel</button>
                <button type="submit" id="save">Save product</button></div>
        </form>
    </dialog>
</div>

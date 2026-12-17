<section><h1>Categories</h1><a class="btn" href="?s=categories&a=create">+ Add category</a></section>
<p>Deleting a category keeps its products and clears their category.</p>
<div class="panel">
<?php foreach ($categories as $row): ?>
<article><div class="grow"><b><?= h($row['name']) ?></b><p><?= h($row['description']) ?></p><small>Created <?= h($row['created_at']) ?></small></div>
<span><?= h($row['total']) ?> products</span><?php require APP.'/views/actions.php'; ?></article>
<?php endforeach; if (!$categories): ?><p>No categories yet.</p><?php endif ?></div>

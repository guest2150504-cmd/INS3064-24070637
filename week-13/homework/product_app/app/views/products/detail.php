<h1><?= h($item['name']) ?></h1><div class="panel form">
<?php if ($item['image']): ?><img class="large" src="uploads/<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>"><?php endif ?>
<b><?= h($item['category']??'Uncategorized') ?> &middot; $<?= h($item['price']) ?></b>
<p><?= nl2br(h($item['description'])) ?></p>
<small>Created <?= h($item['created_at']) ?> &middot; Updated <?= h($item['updated_at']) ?></small>
<?php $row=$item; require APP.'/views/actions.php'; ?><a href="?s=products">Back to products</a></div>

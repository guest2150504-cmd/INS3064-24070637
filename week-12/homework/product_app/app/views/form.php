<form method="post" class="panel form" enctype="multipart/form-data">
<input type="hidden" name="token" value="<?= h($token) ?>">
<label>Name<input name="name" required maxlength="<?= $section==='products'?200:100 ?>" value="<?= h($item['name']??'') ?>"></label>
<?php if ($section==='products'): ?>
<label>Price (USD)<input type="number" step=".01" min="0" max="99999999.99" name="price" required value="<?= h($item['price']??'') ?>"></label>
<label>Category<select name="category_id" required><option value="">Select category</option>
<?php foreach ($categories as $c): ?><option value="<?= h($c['id']) ?>" <?= ($item['category_id']??0)==$c['id']?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach ?>
</select></label>
<?php if (!$categories): ?><a href="?s=categories&a=create">Create a category first</a><?php endif ?>
<?php if (!empty($item['image'])): ?><img src="uploads/<?= h($item['image']) ?>" alt="Current image"> Leave blank to keep this image.<?php endif ?>
<label>Image � JPEG, PNG or GIF up to 2 MB<input type="file" name="image" accept="image/jpeg,image/png,image/gif"></label>
<?php endif ?>
<label>Description<textarea name="description" rows="4" maxlength="3000"><?= h($item['description']??'') ?></textarea></label>
<div><button>Save <?= h(strtolower($label)) ?></button> <a href="<?= h($home) ?>">Cancel</a></div></form>

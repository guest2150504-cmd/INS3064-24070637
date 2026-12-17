<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h(ucfirst($section)) ?> � Form Studio</title><link rel="stylesheet" href="css/style.css"></head>
<body><header><nav><strong>? Form Studio</strong>
<?php foreach (['products','categories'] as $s): ?>
<a class="<?= $section===$s?'active':'' ?>" href="?s=<?= h($s) ?>"><?= h(ucfirst($s)) ?></a>
<?php endforeach ?></nav></header>
<main><small>CATALOG MANAGEMENT</small>
<?php if ($flash): ?><p role="alert" class="<?= $flash['error']?'error':'success' ?>"><?= h($flash['message']) ?></p><?php endif ?>
<?php require APP."/views/$section/$action.php"; ?>
</main></body></html>

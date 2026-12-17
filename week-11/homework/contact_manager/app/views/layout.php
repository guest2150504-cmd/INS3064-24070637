<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= escape($title) ?> | Contact Manager</title><link rel="stylesheet" href="css/style.css"></head>
<body><header><nav><a href="?route=/">Contact Manager</a></nav></header><main>
<h1><?= escape($title) ?></h1>
<?php if ($flash): ?><p class="success" role="status"><?= escape($flash) ?></p><?php endif ?>
<?php require __DIR__ . '/contacts/' . $view . '.php'; ?>
</main></body></html>

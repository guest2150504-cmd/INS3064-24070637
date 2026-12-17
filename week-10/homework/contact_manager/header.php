<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($title) ?> | Contact Manager</title><link rel="stylesheet" href="style.css"></head>
<body><header><nav><a href="index.php">Contact Manager</a></nav></header><main><h1><?= h($title) ?></h1>
<?php if (isset($_SESSION['flash'])): [$kind,$message]=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<p role="status" class="<?= h($kind) ?>"><?= h($message) ?></p><?php endif ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h(ucfirst(str_replace('-', ' ', $section==='auth' || $section==='user' ? $action : $section))) ?> | Form Studio</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/account.css">
    <script src="catalog.js" defer></script>
    <?php $catalog = $section === 'products' && $action === 'index'; if ($catalog): ?>
    <meta name="csrf-token" content="<?= h(Csrf::token()) ?>">
    <script defer src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script defer src="js/app.js"></script>
    <?php endif ?>
</head>
<body>
<header><nav>
    <strong><span class="mark" aria-hidden="true"></span>Form Studio</strong>
    <?php if ($section !== 'auth'): ?>
        <?php foreach (['products','categories','profile'] as $s): ?>
        <a class="<?= ($section===$s || ($section==='user' && $s==='profile'))?'active':'' ?>" href="?s=<?= h($s) ?>"><?= h(ucfirst($s)) ?></a>
        <?php endforeach ?>
        <form method="post" action="?s=logout"><?php require APP.'/views/token.php'; ?><button>Log out</button></form>
    <?php else: ?><span class="edition">INS3064 &nbsp; / &nbsp; HOMEWORK 15</span><?php endif ?>
</nav></header>
<?php if ($catalog): ?>
<div id="busy" role="status" hidden><span></span> Updating catalog</div>
<?php endif ?>
<main>
<?php if ($section === 'auth'): ?>
<div class="entry">
    <aside aria-hidden="true">
        <svg preserveAspectRatio="xMidYMid slice" viewBox="0 0 420 470" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="shade"><stop stop-color="#b84521"/><stop offset=".6" stop-color="#f47740"/><stop offset="1" stop-color="#ff9d5e"/></linearGradient>
                <linearGradient id="clay"><stop stop-color="#9c7653"/><stop offset=".65" stop-color="#e8cca0"/><stop offset="1" stop-color="#fff3d6"/></linearGradient>
            </defs>
            <rect width="420" height="470" fill="#e8ddc7"/>
            <path d="M85 0H420V296L0 400V116Z" fill="#f6edd9"/>
            <path d="M315 0h105v217L77 319v-64Z" fill="#fff8e7"/>
            <path d="M0 360H420V470H0Z" fill="#d5b995"/>
            <ellipse cx="137" cy="389" rx="137" ry="12" fill="#a78965"/>
            <ellipse cx="279" cy="425" rx="90" ry="9" fill="#ac8f6b"/>
            <path d="M170 188h20v169q0 11 50 23v8H120v-8q50-12 50-23Z" fill="#173e35"/>
            <ellipse cx="180" cy="387" rx="60" ry="7" fill="#14392f"/>
            <path d="M48 200a132 125 0 0 1 264 0Z" fill="url(#shade)"/>
            <ellipse cx="180" cy="200" rx="132" ry="9" fill="#ad4824"/>
            <ellipse cx="180" cy="201" rx="105" ry="5" fill="#ffd07c"/>
            <path d="M290 255h54v35c0 26 38 37 38 78q0 33-23 55-42 13-84 0-23-22-23-55c0-41 38-52 38-78Z" fill="url(#clay)"/>
            <ellipse cx="317" cy="255" rx="27" ry="5" fill="#8d7156"/>
        </svg>
        <div><span>01 &nbsp; / &nbsp; LIGHTING</span><b>Cove lamp</b></div>
    </aside>
    <div class="account">
<?php else: ?>
<small>CATALOG MANAGEMENT &nbsp; / &nbsp; <?= h($_SESSION['username']) ?></small>
<?php endif ?>
<?php if ($flash): ?><p role="alert" class="<?= $flash['error']?'error':'success' ?>"><?= h($flash['message']) ?></p><?php endif ?>
<?php require APP."/views/$section/$action.php"; ?>
<?php if ($section === 'auth'): ?></div></div><?php endif ?>
</main>
</body>
</html>

<?php
require_once __DIR__.'/product_app/app/core/Security.php';
Security::headers();
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$prefix = '/INS3064/product_app/';
$public = $prefix.'public/';
if (in_array($path, [$public, $public.'index.php', $public.'login', $public.'register'], true)) {
    require __DIR__.'/product_app/public/index.php';
    return;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    http_response_code(403);
    exit('403 Forbidden.');
}
if (in_array($path, ['/', $prefix, $prefix.'index.php', rtrim($prefix, '/')], true)) {
    header('Location: '.$public);
    exit;
}
foreach (['css/style.css'=>'text/css','css/account.css'=>'text/css','catalog.js'=>'text/javascript'] as $name=>$type) {
    if ($path === $public.$name) {
        header('Content-Type: '.$type);
        readfile(__DIR__.'/product_app/public/'.$name);
        exit;
    }
}
if (preg_match('~^/INS3064/product_app/public/uploads/([a-f0-9]{32}\.(?:jpg|png|jpeg|gif))$~D',$path,$matches)) {
    $file = __DIR__.'/product_app/public/uploads/'.$matches[1];
    if (is_file($file)) {
        header('Content-Type: '.mime_content_type($file));
        readfile($file);
        exit;
    }
}
http_response_code(404);
echo 'Page not found.';

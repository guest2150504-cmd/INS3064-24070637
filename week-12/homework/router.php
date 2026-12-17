<?php
$path = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$prefix = '/INS3064/product_app/';
if ($path === $prefix || $path === '/') {
    header("Location: {$prefix}public/");
    exit;
}
if ($path === $prefix.'public/' || $path === $prefix.'public/index.php') {
    require __DIR__.'/product_app/public/index.php';
    return;
}
if ($path === $prefix.'public/css/style.css') {
    header('Content-Type: text/css');
    readfile(__DIR__.'/product_app/public/css/style.css');
    return;
}
if (preg_match('~^/INS3064/product_app/public/uploads/([a-f0-9]{32}\.(?:jpg|png|jpeg|gif))$~D',$path,$matches)) {
    $file = __DIR__.'/product_app/public/uploads/'.$matches[1];
    if (is_file($file)) {
        header('Content-Type: '.mime_content_type($file));
        readfile($file);
        return;
    }
}
http_response_code(404);

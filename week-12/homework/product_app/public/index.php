<?php
session_start();
header('X-Content-Type-Options: nosniff');
define('APP',dirname(__DIR__).'/app');
foreach (['core/Model','core/Upload','core/Controller','models/CategoryModel','models/ProductModel',
          'controllers/CategoryController','controllers/ProductController'] as $file) require APP.'/'.$file.'.php';

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function field(array $values,string $key): string {
    return is_string($values[$key] ?? null) ? trim($values[$key]) : '';
}
function redirectTo($url,$message,$error=false,$old=[]) {
    $_SESSION['flash'] = compact('message','error','old');
    header('Location: '.$url,true,303);
    exit;
}
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$section = field($_GET,'s') === 'categories' ? 'categories' : 'products';
$action = field($_GET,'a') ?: 'index';
$id = (int)field($_GET,'id');
$post = $_SERVER['REQUEST_METHOD']==='POST';
$allowed = $post ? ['create','edit','delete'] : ['index','create','edit','detail'];
if (!in_array($action,$allowed,true) || ($section==='categories' && $action==='detail')) {
    http_response_code(404);
    exit('Page not found.');
}
if ($post && !hash_equals($_SESSION['token'],field($_POST,'token'))) {
    redirectTo('?s='.$section,'Form expired or request too large. Try again.',true);
}
try {
    $db = require dirname(__DIR__).'/config/database.php';
    $controller = $section==='products' ? new ProductController($db) : new CategoryController($db);
    $controller->dispatch($action,$id,$post);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Database unavailable. Check MySQL, config/database.php and sql/schema.sql.';
}

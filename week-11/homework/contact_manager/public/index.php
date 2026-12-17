<?php
use App\Core\Router;

require dirname(__DIR__) . '/bootstrap.php';
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));
try {
    (new Router())->dispatch(input($_GET, 'route', '/'), $_SERVER['REQUEST_METHOD']);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo 'Database unavailable. Import setup.sql and check config/database.php.';
}

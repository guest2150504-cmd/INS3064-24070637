<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
define('APP', dirname(__DIR__).'/app');
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isApi = preg_match('~^(.*?)/(?:public/)?api(?:/(.*))?$~D', $requestPath, $match);
define('IS_API', (bool)$isApi);
define('API_ROUTE', trim($match[2] ?? '', '/'));
$root = IS_API ? $match[1] : preg_replace('~/public(?:/.*)?$~', '', $requestPath);
define('COOKIE_PATH', rtrim($root, '/').'/');
foreach (['core','models','controllers'] as $dir) {
    spl_autoload_register(static function(string $class) use ($dir) {
        $file = APP.'/'.$dir.'/'.$class.'.php';
        if (is_file($file)) require_once $file;
    });
}
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function field(array $values, string $key): string {
    return is_string($values[$key] ?? null) ? trim($values[$key]) : '';
}
function secret(string $key): string {
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}
function redirectTo(string $url, string $message, bool $error=false, array $old=[]): void {
    $_SESSION['flash'] = compact('message','error','old');
    header('Location: '.$url, true, 303);
    exit;
}
function takeFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
Security::headers();
try {
    Auth::start();
    Router::dispatch(Database::connect());
} catch (Throwable $e) {
    error_log('Form Studio: '.get_class($e).' in '.basename($e->getFile()).' line '.$e->getLine());
    if (IS_API) ApiController::send(500, 'The catalog is temporarily unavailable. Please try again.');
    http_response_code(500);
    echo 'The catalog is temporarily unavailable. Please try again later.';
}

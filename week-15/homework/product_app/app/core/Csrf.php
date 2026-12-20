<?php
final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    public static function validate(): void
    {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
        if (!is_string($token) || !hash_equals(self::token(), $token)) {
            if (IS_API) ApiController::send(403, 'Your form expired. Reload this page and try again.');
            http_response_code(403);
            exit('403 Forbidden. Reload the page and try again.');
        }
    }
}

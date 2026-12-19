<?php
final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    public static function validate(): void
    {
        $token = $_POST['csrf_token'] ?? null;
        if (!is_string($token) || !hash_equals(self::token(), $token)) {
            http_response_code(403);
            exit('403 Forbidden. This form has expired or is invalid. Reload the page and try again.');
        }
    }
}

<?php
final class Security
{
    public static function headers(): void
    {
        header_remove('X-Powered-By');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self' https://code.jquery.com; base-uri 'none'; form-action 'self'; frame-ancestors 'none'; object-src 'none'");
    }

    public static function cookie(): array
    {
        return [
            'path' => COOKIE_PATH,
            'secure' => getenv('APP_ENV') === 'production' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ];
    }
}

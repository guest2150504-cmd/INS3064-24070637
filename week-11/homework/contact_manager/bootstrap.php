<?php
spl_autoload_register(function (string $class): void {
    $parts = explode('\\', $class);
    if (count($parts) !== 3 || $parts[0] !== 'App') return;
    $file = __DIR__ . '/app/' . strtolower($parts[1]) . '/' . $parts[2] . '.php';
    if (is_file($file)) require $file;
});

function escape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input(array $source, string $key, string $default = ''): string
{
    return is_string($source[$key] ?? null) ? trim($source[$key]) : $default;
}

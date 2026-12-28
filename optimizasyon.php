<?php

declare(strict_types=1);

function enable_fast_response(): void
{
    if (!headers_sent() && function_exists('header')) {
        header('Cache-Control: public, max-age=300, stale-while-revalidate=60');
        header('Vary: Accept-Encoding');
    }

    if (function_exists('ob_start') && ob_get_level() === 0) {
        ob_start();
    }
}

function cached_json_read(string $path): array
{
    static $cache = [];

    if (array_key_exists($path, $cache)) {
        return $cache[$path];
    }

    if (!is_file($path)) {
        $cache[$path] = [];
        return $cache[$path];
    }

    $content = @file_get_contents($path);
    if ($content === false || trim($content) === '') {
        $cache[$path] = [];
        return $cache[$path];
    }

    $decoded = json_decode($content, true);
    $cache[$path] = is_array($decoded) ? $decoded : [];
    return $cache[$path];
}

function cached_json_write(string $path, array $data): void
{
    static $cache = [];

    $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($encoded === false) {
        return;
    }

    file_put_contents($path, $encoded, LOCK_EX);
    $cache[$path] = $data;
}

function optimize_session_boot(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['cart'] = $_SESSION['cart'] ?? [];
    $_SESSION['users'] = $_SESSION['users'] ?? [];
    $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
}

enable_fast_response();

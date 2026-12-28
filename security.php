<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$_SERVER['REQUEST_METHOD'] = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function secure_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header('Content-Security-Policy: default-src ' . "'self'" . '; img-src ' . "'self'" . ' https: data:; script-src ' . "'self'" . ' ' . "'unsafe-inline'" . ' https://cdnjs.cloudflare.com; worker-src ' . "'self'" . ' blob: https://cdnjs.cloudflare.com; style-src ' . "'self'" . ' ' . "'unsafe-inline'" . ' https://fonts.googleapis.com; font-src ' . "'self'" . ' https://fonts.gstatic.com data:; connect-src ' . "'self'" . ' https://wa.me; frame-ancestors ' . "'none'" . ';');
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains', false);
}

function request_ip(): string
{
    $raw = $_SERVER['HTTP_CF_CONNECTING_IP']
        ?? $_SERVER['HTTP_X_FORWARDED_FOR']
        ?? $_SERVER['REMOTE_ADDR']
        ?? 'unknown';

    if (is_string($raw) && str_contains($raw, ',')) {
        $raw = trim(explode(',', $raw)[0]);
    }

    return filter_var($raw, FILTER_VALIDATE_IP) ? $raw : 'unknown';
}

function rate_limit(string $key, int $limit = 30, int $windowInSeconds = 60): bool
{
    if (!isset($_SESSION['rate_limits']) || !is_array($_SESSION['rate_limits'])) {
        $_SESSION['rate_limits'] = [];
    }

    $now = time();
    $entry = $_SESSION['rate_limits'][$key] ?? ['count' => 0, 'time' => $now];

    if (($now - (int) $entry['time']) > $windowInSeconds) {
        $entry = ['count' => 0, 'time' => $now];
    }

    if ((int) $entry['count'] >= $limit) {
        return false;
    }

    $entry['count'] = (int) $entry['count'] + 1;
    $entry['time'] = $now;
    $_SESSION['rate_limits'][$key] = $entry;

    return true;
}

function csrf_token(): string
{
    return (string) ($_SESSION['csrf'] ?? '');
}

function verify_csrf(string $token): bool
{
    return hash_equals((string) ($_SESSION['csrf'] ?? ''), $token);
}

function sanitize_string(?string $value, int $maxLength = 255): string
{
    $string = trim((string) $value);
    $string = preg_replace('/\s+/u', ' ', $string) ?? $string;
    $string = strip_tags($string);

    if (mb_strlen($string, 'UTF-8') > $maxLength) {
        $string = mb_substr($string, 0, $maxLength, 'UTF-8');
    }

    return $string;
}

function sanitize_email(?string $value): string
{
    $email = strtolower(trim((string) $value));
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';
}

function sanitize_product_id(?string $value): string
{
    $slug = strtolower(trim((string) $value));
    return preg_match('/^[a-z0-9_-]+$/', $slug) ? $slug : '';
}

function safe_redirect(string $url): never
{
    $target = preg_replace('/[\r\n\x00]/', '', $url) ?? '?page=home';

    if (!preg_match('/^\?/', $target) && !preg_match('/^https?:\/\//i', $target)) {
        $target = '?page=home';
    }

    header('Location: ' . $target);
    exit;
}

function ensure_https(): void
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return;
    }

    if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return;
    }

    if (!headers_sent()) {
        header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        exit;
    }
}

secure_headers();

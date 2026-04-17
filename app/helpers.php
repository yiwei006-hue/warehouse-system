<?php

declare(strict_types=1);

function config(string $key, $default = null) {
    $cfg = $GLOBALS['WMS_CONFIG'] ?? [];
    $parts = explode('.', $key);
    $val = $cfg;
    foreach ($parts as $p) {
        if (is_array($val) && array_key_exists($p, $val)) {
            $val = $val[$p];
        } else {
            return $default;
        }
    }
    return $val;
}

function base_path(): string {
    return (string)config('app.base_path', '');
}

function url(string $path = ''): string {
    $bp = rtrim(base_path(), '/');
    $p = '/' . ltrim($path, '/');
    return $bp . $p;
}

function redirect(string $to): void {
    header('Location: ' . $to);
    exit;
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function flash_set(string $key, string $message): void {
    $_SESSION['_flash'][$key] = $message;
}

function flash_get(string $key): ?string {
    if (!isset($_SESSION['_flash'][$key])) return null;
    $msg = (string)$_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $msg;
}


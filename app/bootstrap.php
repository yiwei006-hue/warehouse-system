<?php

declare(strict_types=1);

// Basic bootstrap for the WMS app.

date_default_timezone_set('UTC');

$configPath = __DIR__ . '/../config/config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    echo "Missing config/config.php. Copy config/config.example.php to config.php.";
    exit;
}

$config = require $configPath;

if (!empty($config['app']['session_name'])) {
    session_name((string)$config['app']['session_name']);
}
session_start();

if (!empty($config['app']['debug'])) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/core/DB.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/ScanLogger.php';
require_once __DIR__ . '/core/View.php';
require_once __DIR__ . '/core/Router.php';

// Share config globally (simple approach for MVP)
$GLOBALS['WMS_CONFIG'] = $config;


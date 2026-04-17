<?php

// Database connection (mysqli style)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$password = '123456';
$database = 'wms';

$conn = new mysqli($host, $user, $password, $database);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Share mysqli connection globally for the app
$GLOBALS['WMS_DB'] = $conn;

// App config
return [
    'app' => [
        'name' => 'WMS',
        'debug' => true,
        // Base path under htdocs, for URLs. Example: /warehouse%20management/public
        'base_path' => '/warehouse%20management/public',
        'session_name' => 'WMSSESSID',
    ],
    'db' => [
        'host' => $host,
        'name' => $database,
        'user' => $user,
        'pass' => $password,
        'charset' => 'utf8mb4',
    ],
];


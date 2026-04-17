<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

// Default route: if not logged in -> login
if (!Auth::check() && (string)($_GET['r'] ?? '') === '') {
    redirect(url('index.php?r=auth/login'));
}

Router::dispatch();


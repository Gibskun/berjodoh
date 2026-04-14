<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

use App\Support\SessionAuth;

$user = SessionAuth::user();

if ($user === null) {
    header('Location: login.html?next=' . rawurlencode('admin.php'));
    exit;
}

if ($user->role !== 'admin') {
    header('Location: index.html');
    exit;
}

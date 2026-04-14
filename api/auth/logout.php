<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Support\JsonResponse;
use App\Support\Csrf;
use App\Support\SessionAuth;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$raw = file_get_contents('php://input') ?: '{}';
$data = json_decode($raw, true);
$csrf = is_array($data) ? ($data['csrf_token'] ?? null) : null;
if ($csrf === null) {
    $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
}
if (!Csrf::validate(is_string($csrf) ? $csrf : null)) {
    JsonResponse::send(419, ['ok' => false, 'error' => 'CSRF tidak valid.']);
}

SessionAuth::logout();

JsonResponse::send(200, ['ok' => true]);

<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\User;
use App\Support\JsonResponse;
use App\Support\SessionAuth;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$admin = SessionAuth::user();
if ($admin === null || $admin->role !== 'admin') {
    JsonResponse::send(403, ['ok' => false, 'error' => 'admin_only']);
}

$rows = [];
foreach (User::query()->orderBy('id')->get() as $u) {
    $rows[] = [
        'id' => $u->id,
        'email' => $u->email,
        'name' => $u->name,
        'username' => $u->username,
        'role' => $u->role,
        'is_active' => array_key_exists('is_active', $u->getAttributes()) ? (bool) $u->getAttributes()['is_active'] : true,
        'jelajahi_allowed' => (bool) $u->jelajahi_allowed,
        'subscription_active' => SessionAuth::hasActiveSubscription($u),
    ];
}

JsonResponse::send(200, ['ok' => true, 'users' => $rows]);

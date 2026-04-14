<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\User;
use App\Support\Csrf;
use App\Support\JsonResponse;
use App\Support\SessionAuth;
use App\Support\SubscriptionJelajahiSync;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$actor = SessionAuth::user();
if ($actor === null || $actor->role !== 'admin') {
    JsonResponse::send(403, ['ok' => false, 'error' => 'admin_only']);
}

$raw = file_get_contents('php://input') ?: '{}';
$data = json_decode($raw, true);
if (!is_array($data)) {
    JsonResponse::send(400, ['ok' => false, 'error' => 'Invalid JSON']);
}

$csrf = $data['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
if (!Csrf::validate(is_string($csrf) ? $csrf : null)) {
    JsonResponse::send(419, ['ok' => false, 'error' => 'CSRF tidak valid.']);
}

$targetId = isset($data['user_id']) ? (int) $data['user_id'] : 0;
if ($targetId <= 0) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'user_id tidak valid']);
}

$hasRole = array_key_exists('role', $data);
$hasJelajahi = array_key_exists('jelajahi_allowed', $data);
$hasActive = array_key_exists('is_active', $data);
if (!$hasRole && !$hasJelajahi && !$hasActive) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'role, jelajahi_allowed, atau is_active wajib ada salah satu']);
}

$target = User::find($targetId);
if ($target === null) {
    JsonResponse::send(404, ['ok' => false, 'error' => 'User tidak ditemukan']);
}

$roleBefore = $target->role;

$parseBool = static function ($raw): ?bool {
    if (is_bool($raw)) {
        return $raw;
    }
    if ($raw === 1 || $raw === 0) {
        return (bool) $raw;
    }
    if ($raw === '1' || $raw === '0') {
        return $raw === '1';
    }

    return null;
};

if ($hasActive) {
    $activeBool = $parseBool($data['is_active']);
    if ($activeBool === null) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'is_active harus true/false']);
    }
    if ($activeBool === false && $target->id === $actor->id) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
    }
    if ($activeBool === false && $target->role === 'admin') {
        $other = User::query()
            ->where('role', 'admin')
            ->where('id', '!=', $target->id)
            ->where('is_active', true)
            ->exists();
        if (!$other) {
            JsonResponse::send(422, [
                'ok' => false,
                'error' => 'last_admin',
                'message' => 'Harus ada minimal satu admin aktif.',
            ]);
        }
    }
    $target->is_active = $activeBool;
    if ($activeBool === false) {
        $target->jelajahi_allowed = false;
        SubscriptionJelajahiSync::expireAllForUser($target->id);
    }
}

if ($hasRole) {
    $newRole = $data['role'];
    if (!is_string($newRole) || !in_array($newRole, ['user', 'admin'], true)) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'role harus user atau admin']);
    }
    if ($newRole === 'user' && $target->role === 'admin') {
        $adminCount = User::query()->where('role', 'admin')->count();
        if ($adminCount <= 1) {
            JsonResponse::send(422, [
                'ok' => false,
                'error' => 'last_admin',
                'message' => 'Minimal satu admin harus ada.',
            ]);
        }
    }
    $target->role = $newRole;
}

if ($hasJelajahi) {
    $allowedBool = $parseBool($data['jelajahi_allowed']);
    if ($allowedBool === null) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'jelajahi_allowed harus true/false']);
    }
    if ($target->role === 'admin') {
        // abaikan
    } elseif (array_key_exists('is_active', $target->getAttributes()) && !$target->is_active) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'Aktifkan akun terlebih dahulu untuk mengubah Jelajahi.']);
    } else {
        $target->jelajahi_allowed = $allowedBool;
        SubscriptionJelajahiSync::syncForMember($target, $allowedBool);
    }
}

if ($hasRole && $roleBefore === 'admin' && $target->role === 'user') {
    SubscriptionJelajahiSync::syncForMember($target, (bool) $target->jelajahi_allowed);
}

$target->save();
$target->refresh();

$attrs = $target->getAttributes();
$isActiveOut = array_key_exists('is_active', $attrs) ? (bool) $attrs['is_active'] : true;

JsonResponse::send(200, [
    'ok' => true,
    'user' => [
        'id' => $target->id,
        'email' => $target->email,
        'name' => $target->name,
        'username' => $target->username,
        'role' => $target->role,
        'is_active' => $isActiveOut,
        'jelajahi_allowed' => (bool) $target->jelajahi_allowed,
        'subscription_active' => SessionAuth::hasActiveSubscription($target),
    ],
]);

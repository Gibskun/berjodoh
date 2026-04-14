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

$admin = SessionAuth::user();
if ($admin === null || $admin->role !== 'admin') {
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

if (!array_key_exists('jelajahi_allowed', $data)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'jelajahi_allowed wajib']);
}
$rawAllowed = $data['jelajahi_allowed'];
$allowedBool = null;
if (is_bool($rawAllowed)) {
    $allowedBool = $rawAllowed;
} elseif ($rawAllowed === 1 || $rawAllowed === 0) {
    $allowedBool = (bool) $rawAllowed;
} elseif ($rawAllowed === '1' || $rawAllowed === '0') {
    $allowedBool = $rawAllowed === '1';
}
if ($allowedBool === null) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'jelajahi_allowed harus true/false']);
}

$target = User::find($targetId);
if ($target === null) {
    JsonResponse::send(404, ['ok' => false, 'error' => 'User tidak ditemukan']);
}
if ($target->role === 'admin') {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Tidak perlu mengubah admin']);
}
$ta = $target->getAttributes();
if (array_key_exists('is_active', $ta)) {
    $ia = $ta['is_active'];
    if ($ia === 0 || $ia === false || $ia === '0') {
        JsonResponse::send(422, ['ok' => false, 'error' => 'Akun tidak aktif.']);
    }
}

$target->jelajahi_allowed = $allowedBool;
$target->save();
SubscriptionJelajahiSync::syncForMember($target, $allowedBool);

JsonResponse::send(200, [
    'ok' => true,
    'user_id' => $target->id,
    'jelajahi_allowed' => (bool) $target->jelajahi_allowed,
]);

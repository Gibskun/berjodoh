<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\ProfileLike;
use App\Models\User;
use App\Support\JsonResponse;
use App\Support\SessionAuth;
use App\Support\Csrf;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$user = SessionAuth::user();
if (!SessionAuth::canAccessJelajahiProfil($user) || !SessionAuth::canViewJelajahiCandidates($user)) {
    JsonResponse::send(403, ['ok' => false, 'error' => 'Forbidden']);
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

$likedId = isset($data['liked_user_id']) ? (int) $data['liked_user_id'] : 0;
if ($likedId <= 0 || $likedId === $user->id) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Profil tidak valid.']);
}

$target = User::find($likedId);
if ($target === null) {
    JsonResponse::send(404, ['ok' => false, 'error' => 'Tidak ditemukan.']);
}
if ($target->role !== 'user') {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Profil tidak tersedia.']);
}
$tattrs = $target->getAttributes();
if (array_key_exists('is_active', $tattrs)) {
    $ia = $tattrs['is_active'];
    if ($ia === 0 || $ia === false || $ia === '0') {
        JsonResponse::send(422, ['ok' => false, 'error' => 'Profil tidak tersedia.']);
    }
}

$exists = ProfileLike::query()
    ->where('liker_user_id', $user->id)
    ->where('liked_user_id', $likedId)
    ->exists();

if ($exists) {
    ProfileLike::query()
        ->where('liker_user_id', $user->id)
        ->where('liked_user_id', $likedId)
        ->delete();
    JsonResponse::send(200, ['ok' => true, 'liked' => false]);
}

ProfileLike::create([
    'liker_user_id' => $user->id,
    'liked_user_id' => $likedId,
]);

JsonResponse::send(200, ['ok' => true, 'liked' => true]);

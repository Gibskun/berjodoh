<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\User;
use App\Support\JsonResponse;
use App\Support\SessionAuth;
use App\Support\Csrf;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$user = SessionAuth::user();
if ($user === null) {
    JsonResponse::send(401, ['ok' => false, 'error' => 'Belum masuk.']);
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

if (array_key_exists('email', $data)) {
    $newEmail = trim(strtolower((string) $data['email']));
    $oldEmail = strtolower((string) $user->email);
    if ($newEmail !== $oldEmail) {
        if ($newEmail === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            JsonResponse::send(422, ['ok' => false, 'error' => 'Format email tidak valid.']);
        }
        $pw = isset($data['current_password']) ? (string) $data['current_password'] : '';
        if ($pw === '' || !password_verify($pw, $user->password)) {
            JsonResponse::send(422, ['ok' => false, 'error' => 'Masukkan kata sandi saat ini dengan benar untuk mengganti email.']);
        }
        $taken = User::query()
            ->where('email', $newEmail)
            ->where('id', '!=', $user->id)
            ->exists();
        if ($taken) {
            JsonResponse::send(422, ['ok' => false, 'error' => 'Email sudah dipakai akun lain.']);
        }
        $user->email = $newEmail;
        $user->save();
    }
}

if (isset($data['name'])) {
    $user->name = trim((string) $data['name']);
}
if (isset($data['username'])) {
    $user->username = trim((string) $data['username']);
}
$user->save();

$profile = $user->profile;
if ($profile === null) {
    $profile = new \App\Models\Profile(['user_id' => $user->id]);
}

$allowed = [
    'headline', 'bio', 'birth_date', 'gender', 'religion_code', 'city_slug',
    'location_label', 'occupation', 'company', 'phone', 'website',
];
// sinkronkan headline ↔ occupation bila salah satu dikirim
if (isset($data['headline']) && !isset($data['occupation'])) {
    $data['occupation'] = $data['headline'];
}
if (isset($data['occupation']) && !isset($data['headline'])) {
    $data['headline'] = $data['occupation'];
}
foreach ($allowed as $field) {
    if (array_key_exists($field, $data)) {
        $v = $data[$field];
        $profile->{$field} = is_string($v) ? trim($v) : $v;
    }
}

if (isset($data['interests']) && is_array($data['interests'])) {
    $list = array_values(array_filter(array_map('strval', $data['interests'])));
    $profile->interests_json = json_encode($list, JSON_UNESCAPED_UNICODE);
}
if (isset($data['looking_for']) && is_array($data['looking_for'])) {
    $list = array_values(array_filter(array_map('strval', $data['looking_for'])));
    $profile->looking_for_json = json_encode($list, JSON_UNESCAPED_UNICODE);
}

if (isset($data['current_password']) && isset($data['new_password'])) {
    $cur = (string) $data['current_password'];
    $new = (string) $data['new_password'];
    if ($cur !== '' && $new !== '') {
        if (!password_verify($cur, $user->password)) {
            JsonResponse::send(422, ['ok' => false, 'error' => 'Password saat ini salah.']);
        }
        if (strlen($new) < 8) {
            JsonResponse::send(422, ['ok' => false, 'error' => 'Password baru minimal 8 karakter.']);
        }
        $user->password = password_hash($new, PASSWORD_DEFAULT);
        $user->save();
    }
}

$profile->save();

$user->refresh();

JsonResponse::send(200, [
    'ok' => true,
    'email' => $user->email,
]);

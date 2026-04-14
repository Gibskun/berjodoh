<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\User;
use App\Support\JsonResponse;
use App\Support\Csrf;
use App\Support\SessionAuth;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$raw = file_get_contents('php://input') ?: '{}';
$data = json_decode($raw, true);
if (!is_array($data)) {
    JsonResponse::send(400, ['ok' => false, 'error' => 'Invalid JSON']);
}

$csrf = $data['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
if (!Csrf::validate(is_string($csrf) ? $csrf : null)) {
    JsonResponse::send(419, ['ok' => false, 'error' => 'CSRF tidak valid. Muat ulang halaman.']);
}

$email = isset($data['email']) ? trim((string) $data['email']) : '';
$password = isset($data['password']) ? (string) $data['password'] : '';

if ($email === '' || $password === '') {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Email dan password wajib diisi.']);
}

$user = User::query()->where('email', $email)->first();
if ($user === null || !password_verify($password, $user->password)) {
    JsonResponse::send(401, ['ok' => false, 'error' => 'Email atau password salah.']);
}

$attrs = $user->getAttributes();
if (array_key_exists('is_active', $attrs)) {
    $ia = $attrs['is_active'];
    if ($ia === 0 || $ia === false || $ia === '0') {
        JsonResponse::send(403, ['ok' => false, 'error' => 'Akun ini dinonaktifkan. Hubungi admin.']);
    }
}

SessionAuth::login($user);

JsonResponse::send(200, [
    'ok' => true,
    'user' => [
        'id' => $user->id,
        'email' => $user->email,
        'name' => $user->name,
        'username' => $user->username,
        'role' => $user->role,
    ],
]);

<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\PasswordReset;
use App\Models\User;
use App\Support\Csrf;
use App\Support\JsonResponse;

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

$email = isset($data['email']) ? trim(strtolower((string) $data['email'])) : '';
$resetToken = isset($data['reset_token']) ? (string) $data['reset_token'] : '';
$password = isset($data['password']) ? (string) $data['password'] : '';

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Format email tidak valid.']);
}
if ($resetToken === '' || strlen($password) < 8) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Token tidak valid atau password kurang dari 8 karakter.']);
}

$row = PasswordReset::query()->where('email', $email)->first();
$bad = ['ok' => false, 'error' => 'Token reset tidak valid atau sudah kedaluwarsa. Mulai dari kirim OTP lagi.'];

if ($row === null || $row->reset_token_hash === null || $row->reset_token_hash === '' || $row->reset_expires_at === null) {
    JsonResponse::send(422, $bad);
}

if ($row->reset_expires_at->getTimestamp() < time()) {
    JsonResponse::send(422, $bad);
}

if (!password_verify($resetToken, $row->reset_token_hash)) {
    JsonResponse::send(422, $bad);
}

$user = User::query()->where('email', $email)->first();
if ($user === null) {
    JsonResponse::send(422, $bad);
}

$user->password = password_hash($password, PASSWORD_DEFAULT);
$user->save();
$row->delete();

JsonResponse::send(200, ['ok' => true, 'message' => 'Password berhasil diubah. Silakan masuk.']);

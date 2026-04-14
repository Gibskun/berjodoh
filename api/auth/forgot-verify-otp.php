<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\PasswordReset;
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
$otp = isset($data['otp']) ? preg_replace('/\D/', '', (string) $data['otp']) : '';

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Format email tidak valid.']);
}
if (strlen($otp) !== 6) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Masukkan 6 digit kode OTP.']);
}

$row = PasswordReset::query()->where('email', $email)->first();
$invalid = ['ok' => false, 'error' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Minta kode baru.'];

if ($row === null || $row->otp_hash === null || $row->otp_hash === '' || $row->otp_expires_at === null) {
    JsonResponse::send(422, $invalid);
}

if ($row->otp_expires_at->getTimestamp() < time()) {
    JsonResponse::send(422, $invalid);
}

if (!password_verify($otp, $row->otp_hash)) {
    JsonResponse::send(422, $invalid);
}

$plain = bin2hex(random_bytes(32));
$row->otp_hash = null;
$row->otp_expires_at = null;
$row->reset_token_hash = password_hash($plain, PASSWORD_DEFAULT);
$row->reset_expires_at = date('Y-m-d H:i:s', time() + 900);
$row->save();

JsonResponse::send(200, [
    'ok' => true,
    'reset_token' => $plain,
]);

<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\PasswordReset;
use App\Models\User;
use App\Support\Csrf;
use App\Support\JsonResponse;
use App\Support\MailSender;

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
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Format email tidak valid.']);
}

$generic = [
    'ok' => true,
    'message' => 'Jika email terdaftar, Anda akan menerima kode OTP (berlaku 1 menit).',
];

$user = User::query()->where('email', $email)->first();
if ($user === null) {
    JsonResponse::send(200, $generic);
}

$attrs = $user->getAttributes();
if (array_key_exists('is_active', $attrs)) {
    $ia = $attrs['is_active'];
    if ($ia === 0 || $ia === false || $ia === '0') {
        JsonResponse::send(200, $generic);
    }
}

$otp = (string) random_int(100000, 999999);
$hash = password_hash($otp, PASSWORD_DEFAULT);
$expires = date('Y-m-d H:i:s', time() + 60);

PasswordReset::query()->updateOrCreate(
    ['email' => $email],
    [
        'otp_hash' => $hash,
        'otp_expires_at' => $expires,
        'reset_token_hash' => null,
        'reset_expires_at' => null,
    ]
);

$sent = MailSender::sendOtpEmail($email, $otp);
if (!$sent) {
    error_log('[Berjodoh] Gagal kirim email OTP ke: ' . $email);
}

JsonResponse::send(200, $generic);

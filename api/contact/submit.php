<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\ContactMessage;
use App\Support\JsonResponse;
use App\Support\Csrf;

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

$name = isset($data['name']) ? trim((string) $data['name']) : '';
$email = isset($data['email']) ? trim((string) $data['email']) : '';
$subject = isset($data['subject']) ? trim((string) $data['subject']) : '';
$body = isset($data['message']) ? trim((string) $data['message']) : '';

if ($name === '' || $email === '' || $body === '') {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Nama, email, dan pesan wajib diisi.']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Email tidak valid.']);
}

ContactMessage::create([
    'name' => $name,
    'email' => $email,
    'subject' => $subject !== '' ? $subject : null,
    'body' => $body,
    'created_at' => date('Y-m-d H:i:s'),
]);

JsonResponse::send(201, ['ok' => true, 'message' => 'Pesan berhasil dikirim.']);

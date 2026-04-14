<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\SiteSetting;
use App\Support\Csrf;
use App\Support\JsonResponse;
use App\Support\SessionAuth;
use Illuminate\Database\Capsule\Manager as Capsule;

$admin = SessionAuth::user();
if ($admin === null || $admin->role !== 'admin') {
    JsonResponse::send(403, ['ok' => false, 'error' => 'admin_only']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    JsonResponse::send(200, [
        'ok' => true,
        'whatsapp_phone' => SiteSetting::get('whatsapp_phone', ''),
        'message_regular' => SiteSetting::get('whatsapp_msg_regular', ''),
        'message_premium' => SiteSetting::get('whatsapp_msg_premium', ''),
    ]);
}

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
    JsonResponse::send(419, ['ok' => false, 'error' => 'CSRF tidak valid.']);
}

$phoneRaw = isset($data['whatsapp_phone']) ? (string) $data['whatsapp_phone'] : '';
$digits = preg_replace('/\D+/', '', $phoneRaw) ?? '';

if ($digits !== '' && (strlen($digits) < 8 || strlen($digits) > 15)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Nomor WhatsApp tidak valid (8–15 digit, tanpa +).']);
}

$msgR = isset($data['message_regular']) ? (string) $data['message_regular'] : '';
$msgP = isset($data['message_premium']) ? (string) $data['message_premium'] : '';

$len = static function (string $s): int {
    return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);
};
if ($len($msgR) > 1200) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Pesan Regular terlalu panjang (maks. 1200 karakter).']);
}
if ($len($msgP) > 1200) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Pesan Premium terlalu panjang (maks. 1200 karakter).']);
}

$upsert = static function (string $key, string $value): void {
    Capsule::table('site_settings')->updateOrInsert(
        ['key' => $key],
        ['value' => $value]
    );
};

$upsert('whatsapp_phone', $digits);
$upsert('whatsapp_msg_regular', $msgR);
$upsert('whatsapp_msg_premium', $msgP);

JsonResponse::send(200, [
    'ok' => true,
    'whatsapp_phone' => $digits,
    'message_regular' => $msgR,
    'message_premium' => $msgP,
]);

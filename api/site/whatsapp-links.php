<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\SiteSetting;
use App\Support\JsonResponse;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$rawPhone = SiteSetting::get('whatsapp_phone', '');
$digits = preg_replace('/\D+/', '', $rawPhone) ?? '';

$msgRegular = SiteSetting::get('whatsapp_msg_regular', '');
$msgPremium = SiteSetting::get('whatsapp_msg_premium', '');

$build = static function (string $phoneDigits, string $message): string {
    if ($phoneDigits === '') {
        return '';
    }
    $q = $message === '' ? '' : ('?text=' . rawurlencode($message));

    return 'https://wa.me/' . $phoneDigits . $q;
};

$urlRegular = $build($digits, $msgRegular);
$urlPremium = $build($digits, $msgPremium);

JsonResponse::send(200, [
    'ok' => true,
    'configured' => $digits !== '' && ($urlRegular !== '' || $urlPremium !== ''),
    'url_regular' => $urlRegular,
    'url_premium' => $urlPremium,
]);

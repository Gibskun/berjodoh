<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\CmsContent;
use App\Support\Csrf;
use App\Support\JsonResponse;
use App\Support\SessionAuth;
use Illuminate\Database\Capsule\Manager as Capsule;

$admin = SessionAuth::user();
if ($admin === null || $admin->role !== 'admin') {
    JsonResponse::send(403, ['ok' => false, 'error' => 'admin_only']);
}

$normalizePage = static function ($value): string {
    if (!is_string($value)) {
        return '';
    }
    $page = strtolower(trim($value));
    if ($page === '' || strlen($page) > 120) {
        return '';
    }
    if (!preg_match('/^[a-z0-9._\/-]+$/', $page)) {
        return '';
    }
    return $page;
};

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $page = $normalizePage($_GET['page'] ?? '');
    if ($page === '') {
        JsonResponse::send(422, ['ok' => false, 'error' => 'page_invalid']);
    }

    $rows = CmsContent::query()
        ->where('page_slug', $page)
        ->orderBy('sort_order')
        ->orderBy('content_key')
        ->get(['content_key', 'selector', 'attr_name', 'content_value', 'is_html', 'is_active', 'sort_order'])
        ->map(static function (CmsContent $row): array {
            return [
                'content_key' => (string) $row->content_key,
                'selector' => (string) $row->selector,
                'attr_name' => $row->attr_name !== null ? (string) $row->attr_name : '',
                'content_value' => (string) $row->content_value,
                'is_html' => (bool) $row->is_html,
                'is_active' => (bool) $row->is_active,
                'sort_order' => (int) $row->sort_order,
            ];
        })
        ->values()
        ->all();

    JsonResponse::send(200, ['ok' => true, 'page' => $page, 'entries' => $rows]);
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

$page = $normalizePage($data['page'] ?? '');
if ($page === '') {
    JsonResponse::send(422, ['ok' => false, 'error' => 'page_invalid']);
}

$entries = $data['entries'] ?? null;
if (!is_array($entries)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'entries_invalid']);
}
if (count($entries) > 250) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'entries_too_many']);
}

$normalized = [];
$seenKeys = [];

foreach ($entries as $idx => $entry) {
    if (!is_array($entry)) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'entry_invalid_' . $idx]);
    }

    $key = strtolower(trim((string) ($entry['content_key'] ?? '')));
    if ($key === '' || strlen($key) > 120 || !preg_match('/^[a-z0-9._-]+$/', $key)) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'content_key_invalid_' . $idx]);
    }
    if (isset($seenKeys[$key])) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'content_key_duplicate_' . $key]);
    }
    $seenKeys[$key] = true;

    $selector = trim((string) ($entry['selector'] ?? ''));
    if ($selector === '' || strlen($selector) > 255) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'selector_invalid_' . $idx]);
    }

    $attrName = trim((string) ($entry['attr_name'] ?? ''));
    if ($attrName !== '' && (strlen($attrName) > 64 || !preg_match('/^[a-zA-Z0-9:_-]+$/', $attrName))) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'attr_name_invalid_' . $idx]);
    }

    $value = (string) ($entry['content_value'] ?? '');
    if (strlen($value) > 20000) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'content_value_too_long_' . $idx]);
    }

    $isHtml = !empty($entry['is_html']) ? 1 : 0;
    $isActive = array_key_exists('is_active', $entry) ? (!empty($entry['is_active']) ? 1 : 0) : 1;
    $sortOrder = (int) ($entry['sort_order'] ?? 0);
    if ($sortOrder < -100000 || $sortOrder > 100000) {
        JsonResponse::send(422, ['ok' => false, 'error' => 'sort_order_invalid_' . $idx]);
    }

    $normalized[] = [
        'page_slug' => $page,
        'content_key' => $key,
        'selector' => $selector,
        'attr_name' => $attrName === '' ? null : $attrName,
        'content_value' => $value,
        'is_html' => $isHtml,
        'is_active' => $isActive,
        'sort_order' => $sortOrder,
        'updated_by' => (int) $admin->id,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];
}

Capsule::connection()->transaction(static function () use ($page, $normalized): void {
    Capsule::table('cms_contents')->where('page_slug', $page)->delete();
    if ($normalized !== []) {
        Capsule::table('cms_contents')->insert($normalized);
    }
});

JsonResponse::send(200, [
    'ok' => true,
    'page' => $page,
    'saved' => count($normalized),
]);

<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\CmsContent;
use App\Support\JsonResponse;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$pageRaw = $_GET['page'] ?? '';
$page = is_string($pageRaw) ? strtolower(trim($pageRaw)) : '';
if ($page === '' || strlen($page) > 120 || !preg_match('/^[a-z0-9._\/-]+$/', $page)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'page_invalid']);
}

$rows = CmsContent::query()
    ->where('page_slug', $page)
    ->where('is_active', true)
    ->orderBy('sort_order')
    ->orderBy('content_key')
    ->get(['content_key', 'selector', 'attr_name', 'content_value', 'is_html'])
    ->map(static function (CmsContent $row): array {
        return [
            'content_key' => (string) $row->content_key,
            'selector' => (string) $row->selector,
            'attr_name' => $row->attr_name !== null ? (string) $row->attr_name : '',
            'content_value' => (string) $row->content_value,
            'is_html' => (bool) $row->is_html,
        ];
    })
    ->values()
    ->all();

JsonResponse::send(200, [
    'ok' => true,
    'page' => $page,
    'entries' => $rows,
]);

<?php

declare(strict_types=1);

namespace App\Support;

final class JsonResponse
{
    public static function send(int $code, array $payload): never
    {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($code);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

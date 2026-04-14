<?php

declare(strict_types=1);

namespace App\Support;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function validate(?string $sent): bool
    {
        if ($sent === null || $sent === '') {
            return false;
        }
        $expected = $_SESSION['_csrf'] ?? '';
        return $expected !== '' && hash_equals($expected, $sent);
    }
}

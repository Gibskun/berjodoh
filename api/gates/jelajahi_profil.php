<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

use App\Support\SessionAuth;

$user = SessionAuth::user();

// Hanya tamu yang diarahkan ke login. Member yang belum berlangganan / belum diizinkan
// tetap membuka kandidat.php — UI terkunci + blur diatur di halaman (bukan redirect ke Produk).
if ($user === null) {
    $next = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : 'kandidat.php';
    header('Location: login.html?next=' . rawurlencode($next));
    exit;
}

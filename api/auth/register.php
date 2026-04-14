<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\User;
use App\Models\Profile;
use App\Models\MatchingPreference;
use App\Support\JsonResponse;
use App\Support\Csrf;
use App\Support\SessionAuth;
use App\Support\Religion;
use Illuminate\Database\QueryException;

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
$email = isset($data['email']) ? trim(strtolower((string) $data['email'])) : '';
$password = isset($data['password']) ? (string) $data['password'] : '';
$agama = isset($data['agama']) ? trim((string) $data['agama']) : '';
$ketertarikan = isset($data['ketertarikan']) ? trim((string) $data['ketertarikan']) : '';
$pekerjaan = isset($data['pekerjaan']) ? trim((string) $data['pekerjaan']) : '';
$tujuan = isset($data['tujuan']) ? trim((string) $data['tujuan']) : '';

if ($name === '' || $email === '' || $password === '') {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Nama, email, dan password wajib diisi.']);
}

if (strlen($password) < 8) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Password minimal 8 karakter.']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    JsonResponse::send(422, ['ok' => false, 'error' => 'Format email tidak valid.']);
}

$slug = preg_replace('/[^a-z0-9_]+/i', '_', strtolower(explode('@', $email)[0]));
$username = substr($slug ?: 'user', 0, 80);

try {
    $user = User::create([
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'name' => $name,
        'username' => $username,
        'role' => 'user',
    ]);
} catch (QueryException $e) {
    $dup = ($e->errorInfo[1] ?? 0) == 1062;
    if ($dup || str_contains($e->getMessage(), 'Duplicate')) {
        JsonResponse::send(409, ['ok' => false, 'error' => 'Email sudah terdaftar.']);
    }
    JsonResponse::send(500, ['ok' => false, 'error' => 'Gagal menyimpan akun.']);
}

$religionCode = $agama !== '' ? Religion::codeFromWizardLabel($agama) : 'muslim';

Profile::create([
    'user_id' => $user->id,
    'headline' => $pekerjaan !== '' ? $pekerjaan : null,
    'occupation' => $pekerjaan !== '' ? $pekerjaan : null,
    'religion_code' => $religionCode,
    'is_public' => true,
    'interests_json' => '[]',
    'looking_for_json' => '[]',
]);

MatchingPreference::create([
    'user_id' => $user->id,
    'interested_in' => $ketertarikan !== '' ? $ketertarikan : null,
    'platform_goal' => $tujuan !== '' ? $tujuan : null,
]);

SessionAuth::login($user);

JsonResponse::send(201, [
    'ok' => true,
    'user' => [
        'id' => $user->id,
        'email' => $user->email,
        'name' => $user->name,
        'username' => $user->username,
        'role' => $user->role,
    ],
]);

<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Support\JsonResponse;
use App\Support\SessionAuth;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$user = SessionAuth::user();
if ($user === null) {
    JsonResponse::send(401, ['ok' => false, 'error' => 'Belum masuk.']);
}

$profile = $user->profile;
JsonResponse::send(200, [
    'ok' => true,
    'email' => $user->email,
    'name' => $user->name,
    'username' => $user->username,
    'profile' => $profile ? [
        'headline' => $profile->headline,
        'bio' => $profile->bio,
        'birth_date' => $profile->birth_date,
        'gender' => $profile->gender,
        'religion_code' => $profile->religion_code,
        'city_slug' => $profile->city_slug,
        'location_label' => $profile->location_label,
        'occupation' => $profile->occupation,
        'photo_url' => $profile->photo_url,
        'company' => $profile->company,
        'phone' => $profile->phone,
        'website' => $profile->website,
        'interests' => $profile->getInterestsArray(),
        'looking_for' => $profile->getLookingForArray(),
    ] : null,
]);

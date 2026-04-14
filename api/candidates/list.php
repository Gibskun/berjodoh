<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Models\Profile;
use App\Models\ProfileLike;
use App\Support\JsonResponse;
use App\Support\SessionAuth;
use App\Support\Religion;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    JsonResponse::send(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$user = SessionAuth::user();
if (!SessionAuth::canAccessJelajahiProfil($user)) {
    if ($user === null) {
        JsonResponse::send(401, ['ok' => false, 'error' => 'login_required']);
    }
    if (!SessionAuth::jelajahiEnabled() && $user->role !== 'admin') {
        JsonResponse::send(403, ['ok' => false, 'error' => 'jelajahi_disabled']);
    }
    JsonResponse::send(403, ['ok' => false, 'error' => 'subscription_required']);
}
if (!SessionAuth::canViewJelajahiCandidates($user)) {
    JsonResponse::send(403, ['ok' => false, 'error' => 'jelajahi_pending_approval']);
}

$religion = isset($_GET['religion']) ? (string) $_GET['religion'] : 'all';
$location = isset($_GET['location']) ? (string) $_GET['location'] : 'all';

$q = Profile::query()
    ->with('user')
    ->where('is_public', true)
    ->where('user_id', '!=', $user->id)
    ->whereHas('user', static function ($uq) {
        $uq->where('role', 'user')->where('is_active', true);
    });

if ($religion !== '' && $religion !== 'all') {
    $q->where('religion_code', $religion);
}
if ($location !== '' && $location !== 'all') {
    $q->where('city_slug', $location);
}

$profiles = $q->orderBy('user_id')->get();

$likedIds = ProfileLike::query()
    ->where('liker_user_id', $user->id)
    ->pluck('liked_user_id')
    ->all();
$likedSet = array_fill_keys($likedIds, true);

$genderEmoji = ['male' => '👤 Man', 'female' => '👤 Woman', 'm' => '👤 Man', 'f' => '👤 Woman'];

$out = [];
foreach ($profiles as $p) {
    $u = $p->user;
    if ($u === null) {
        continue;
    }
    $code = $p->religion_code ?? '';
    $genderKey = strtolower((string) ($p->gender ?? ''));
    $genderLabel = $genderEmoji[$genderKey] ?? ('👤 ' . ($p->gender ?: '—'));

    $out[] = [
        'user_id' => $p->user_id,
        'display_name' => $u->name,
        'headline' => $p->headline ?? $p->occupation ?? '',
        'photo_url' => $p->photo_url ?? '',
        'location_label' => $p->location_label ?? '',
        'religion_code' => $code,
        'city_slug' => $p->city_slug ?? '',
        'about_tags' => [
            $genderLabel,
            '😊 ' . Religion::label($code),
        ],
        'looking_for' => $p->getLookingForArray(),
        'interests' => $p->getInterestsArray(),
        'liked' => isset($likedSet[$p->user_id]),
    ];
}

JsonResponse::send(200, ['ok' => true, 'candidates' => $out]);

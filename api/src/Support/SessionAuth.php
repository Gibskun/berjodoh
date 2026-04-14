<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Subscription;
use App\Models\SiteSetting;
use App\Models\User;

final class SessionAuth
{
    public static function userId(): ?int
    {
        $id = $_SESSION['user_id'] ?? null;
        return is_int($id) ? $id : (is_numeric($id) ? (int) $id : null);
    }

    public static function user(): ?User
    {
        $id = self::userId();
        if ($id === null) {
            return null;
        }
        $user = User::find($id);
        if ($user === null) {
            self::logout();

            return null;
        }
        if (!self::userIsActiveFlag($user)) {
            self::logout();

            return null;
        }

        return $user;
    }

    /** True jika akun aktif (jika kolom belum ada di DB, anggap aktif). */
    private static function userIsActiveFlag(User $user): bool
    {
        $attrs = $user->getAttributes();
        if (!array_key_exists('is_active', $attrs)) {
            return true;
        }

        $v = $attrs['is_active'];

        return $v === 1 || $v === true || $v === '1';
    }

    public static function login(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function jelajahiEnabled(): bool
    {
        $v = SiteSetting::get('jelajahi_profil_enabled', '1');
        return $v === '1' || $v === 1 || $v === true;
    }

    public static function hasActiveSubscription(User $user): bool
    {
        if ($user->role === 'admin') {
            return true;
        }
        return Subscription::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', date('Y-m-d H:i:s'));
            })
            ->exists();
    }

    public static function canAccessJelajahiProfil(?User $user): bool
    {
        if (!self::jelajahiEnabled()) {
            return $user !== null && $user->role === 'admin';
        }
        if ($user === null) {
            return false;
        }
        if ($user->role === 'admin') {
            return true;
        }
        return self::hasActiveSubscription($user);
    }

    /**
     * Melihat daftar kandidat & berinteraksi: admin selalu boleh;
     * member perlu langganan aktif (gate halaman) DAN izin admin (jelajahi_allowed).
     */
    public static function canViewJelajahiCandidates(?User $user): bool
    {
        if ($user === null) {
            return false;
        }
        if ($user->role === 'admin') {
            return true;
        }
        if (!self::canAccessJelajahiProfil($user)) {
            return false;
        }
        return (bool) $user->jelajahi_allowed;
    }
}

<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Subscription;
use App\Models\User;

/**
 * Menjaga konsistensi: jelajahi_allowed aktif => langganan aktif; nonaktif => langganan tidak aktif (member saja).
 */
final class SubscriptionJelajahiSync
{
    public static function syncForMember(User $user, bool $jelajahiAllowed): void
    {
        if ($user->role === 'admin') {
            return;
        }
        if (!$jelajahiAllowed) {
            self::expireAllForUser($user->id);

            return;
        }
        $now = date('Y-m-d H:i:s');
        Subscription::query()->where('user_id', $user->id)->update([
            'status' => 'expired',
            'ends_at' => $now,
            'updated_at' => $now,
        ]);
        Subscription::create([
            'user_id' => $user->id,
            'status' => 'active',
            'ends_at' => null,
        ]);
    }

    public static function expireAllForUser(int $userId): void
    {
        $now = date('Y-m-d H:i:s');
        Subscription::query()->where('user_id', $userId)->update([
            'status' => 'expired',
            'ends_at' => $now,
            'updated_at' => $now,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'headline',
        'bio',
        'birth_date',
        'gender',
        'religion_code',
        'city_slug',
        'location_label',
        'occupation',
        'photo_url',
        'is_public',
        'company',
        'phone',
        'website',
        'interests_json',
        'looking_for_json',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getInterestsArray(): array
    {
        return self::decodeJsonList($this->interests_json);
    }

    public function getLookingForArray(): array
    {
        return self::decodeJsonList($this->looking_for_json);
    }

    private static function decodeJsonList(?string $json): array
    {
        if ($json === null || $json === '') {
            return [];
        }
        $d = json_decode($json, true);
        return is_array($d) ? $d : [];
    }
}

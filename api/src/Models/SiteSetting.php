<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function get(string $key, string $default = ''): string
    {
        $row = self::query()->where('key', $key)->first();
        if ($row === null || $row->value === null) {
            return $default;
        }
        return (string) $row->value;
    }
}

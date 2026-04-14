<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordReset extends Model
{
    protected $table = 'password_resets';

    protected $fillable = [
        'email',
        'otp_hash',
        'otp_expires_at',
        'reset_token_hash',
        'reset_expires_at',
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
        'reset_expires_at' => 'datetime',
    ];
}

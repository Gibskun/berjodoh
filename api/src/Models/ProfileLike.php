<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileLike extends Model
{
    protected $table = 'profile_likes';

    public $timestamps = false;

    protected $fillable = ['liker_user_id', 'liked_user_id'];
}

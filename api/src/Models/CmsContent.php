<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsContent extends Model
{
    protected $table = 'cms_contents';

    protected $fillable = [
        'page_slug',
        'content_key',
        'selector',
        'attr_name',
        'content_value',
        'is_html',
        'is_active',
        'sort_order',
        'updated_by',
    ];

    protected $casts = [
        'is_html' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'updated_by' => 'integer',
    ];
}

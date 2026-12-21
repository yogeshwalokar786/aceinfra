<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PressClipping extends Model
{
    protected $fillable = [
        'media_type',
        'publication',
        'published_date',
        'eyebrow',
        'title',
        'description',
        'image',
        'video_path',
        'btn_text',
        'btn_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

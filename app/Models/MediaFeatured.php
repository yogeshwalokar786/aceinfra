<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaFeatured extends Model
{
    protected $table = 'media_featured';

    protected $fillable = [
        'is_active',
        'video_path',
        'poster_path',
        'eyebrow',
        'title',
        'description',
        'btn_text',
        'btn_url',
        'videos',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'videos' => 'array',
    ];
}

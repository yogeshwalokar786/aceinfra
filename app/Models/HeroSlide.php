<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'media_type',
        'media_path',
        'eyebrow',
        'title',
        'subtitle',
        'sort_order',
        'is_active',
    ];
}

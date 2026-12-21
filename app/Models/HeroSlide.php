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
        'btn1_text',
        'btn1_url',
        'btn2_text',
        'btn2_url',
        'stat1_val',
        'stat1_label',
        'stat2_val',
        'stat2_label',
        'stat3_val',
        'stat3_label',
        'sort_order',
        'is_active',
    ];
}

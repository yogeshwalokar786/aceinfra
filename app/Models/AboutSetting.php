<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSetting extends Model
{
    protected $table = 'about_settings';

    protected $fillable = [
        'story_eyebrow',
        'story_title',
        'story_p1',
        'story_p2',
        'story_image',
        'story_btn1_text',
        'story_btn1_url',
        'story_btn2_text',
        'story_btn2_url',
        'vm_eyebrow',
        'vm_title',
        'vm_subtitle',
        'vision_title',
        'vision_text',
        'vision_points',
        'mission_title',
        'mission_text',
        'mission_points',
        'pillars_eyebrow',
        'pillars_title',
        'pillars',
        'faq_eyebrow',
        'faq_title',
        'faq_subtitle',
        'faq_btn_text',
        'faq_btn_url',
    ];

    protected $casts = [
        'vision_points' => 'array',
        'mission_points' => 'array',
        'pillars' => 'array',
    ];

    public static function current(): ?self
    {
        try {
            return static::first();
        } catch (\Throwable $e) {
            return null;
        }
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSetting extends Model
{
    protected $table = 'home_settings';

    protected $fillable = [
        'cap_active',
        'cap_eyebrow',
        'cap_title',
        'cap_subtitle',
        'capabilities',
        'app_active',
        'app_eyebrow',
        'app_title',
        'app_desc',
        'app_image',
        'app_play_url',
        'app_store_url',
        'metrics_active',
        'metrics_eyebrow',
        'metrics_title',
        'metrics_trust_pill',
        'metrics',
        'process_active',
        'process_eyebrow',
        'process_title',
        'process_subtitle',
        'process_steps',
        'walkthrough_active',
        'walkthrough_bg',
        'walkthrough_eyebrow',
        'walkthrough_title',
        'walkthrough_desc',
        'walkthrough_btn_text',
        'walkthrough_btn_url',
        'walkthrough_play_url',
        'rating_score',
        'rating_label',
        'approval_chips',
    ];

    protected $casts = [
        'cap_active' => 'boolean',
        'app_active' => 'boolean',
        'metrics_active' => 'boolean',
        'process_active' => 'boolean',
        'walkthrough_active' => 'boolean',
        'capabilities' => 'array',
        'metrics' => 'array',
        'process_steps' => 'array',
        'approval_chips' => 'array',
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

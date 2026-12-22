<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NriSetting extends Model
{
    protected $table = 'nri_settings';

    protected $fillable = [
        'adv_eyebrow',
        'adv_title',
        'adv_subtitle',
        'advantages',
        'steps_eyebrow',
        'steps_title',
        'steps_subtitle',
        'steps',
        'online_eyebrow',
        'online_title',
        'online_subtitle',
        'online_box_eyebrow',
        'online_box_desc',
        'online_badge1',
        'online_badge2',
        'online_btn_text',
        'online_steps',
        'docs_eyebrow',
        'docs_title',
        'checklist',
        'cta_eyebrow',
        'cta_title',
        'cta_desc',
        'cta_wa_text',
        'cta_phone_text',
        'cta_email_text',
    ];

    protected $casts = [
        'advantages' => 'array',
        'steps' => 'array',
        'online_steps' => 'array',
        'checklist' => 'array',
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

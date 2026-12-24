<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AceeInclusiveSetting extends Model
{
    protected $table = 'acee_inclusive_settings';

    protected $fillable = [
        'gap_eyebrow', 'gap_title', 'gap_subtitle', 'gap_number', 'gap_stat_title', 'gap_stat_desc', 'gap_badges', 'gap_items',
        'id_brand', 'id_member_badge', 'id_card_title', 'id_card_sub', 'id_exclusivity', 'id_eyebrow', 'id_title', 'id_pillars',
        'journey_eyebrow', 'journey_title', 'journey_subtitle', 'stages',
        'hw_eyebrow', 'hw_title', 'hw_subtitle', 'hw_steps',
        'app_eyebrow', 'app_title', 'app_subtitle', 'app_cta_text', 'app_cta_url', 'app_features',
        'trust_eyebrow', 'trust_title', 'trust_subtitle', 'trust_disclaimer', 'trust_items',
        'roles_eyebrow', 'roles_title', 'roles',
        'promise_eyebrow', 'promise_title', 'promise_points', 'promise_quote', 'promise_btn_text', 'promise_btn_url',
        'dl_eyebrow', 'dl_title', 'dl_desc', 'dl_badge', 'dl_btn_text', 'dl_btn_url', 'dl_play_url', 'dl_store_url',
    ];

    protected $casts = [
        'gap_badges' => 'array',
        'gap_items' => 'array',
        'id_pillars' => 'array',
        'stages' => 'array',
        'hw_steps' => 'array',
        'app_features' => 'array',
        'trust_items' => 'array',
        'roles' => 'array',
        'promise_points' => 'array',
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

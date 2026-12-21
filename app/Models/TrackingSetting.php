<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingSetting extends Model
{
    protected $table = 'tracking_settings';

    protected $fillable = [
        'is_enabled',
        'gtm_active',
        'gtm_id',
        'ga4_active',
        'ga4_id',
        'ads_active',
        'ads_id',
        'clarity_active',
        'clarity_id',
        'fb_active',
        'fb_id',
        'gsc_active',
        'gsc_code',
        'bing_active',
        'bing_code',
        'fb_domain_active',
        'fb_domain_code',
        'head_active',
        'head_scripts',
        'body_top_active',
        'body_top_scripts',
        'body_end_active',
        'body_end_scripts',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'gtm_active' => 'boolean',
        'ga4_active' => 'boolean',
        'ads_active' => 'boolean',
        'clarity_active' => 'boolean',
        'fb_active' => 'boolean',
        'gsc_active' => 'boolean',
        'bing_active' => 'boolean',
        'fb_domain_active' => 'boolean',
        'head_active' => 'boolean',
        'body_top_active' => 'boolean',
        'body_end_active' => 'boolean',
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

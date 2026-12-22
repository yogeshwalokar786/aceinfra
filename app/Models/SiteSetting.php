<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected static ?self $cached = null;
    protected static bool $resolved = false;

    protected $fillable = [
        'site_name',
        'header_logo',
        'footer_logo',
        'favicon',
        'preloader_active',
        'footer_about',
        'footer_rera_note',
        'footer_copyright',
        'phone',
        'whatsapp',
        'email',
        'nri_email',
        'office_address',
        'office_hours',
        'office_lat',
        'office_lng',
        'contact_eyebrow',
        'contact_heading',
        'contact_intro',
        'direct_eyebrow',
        'direct_heading',
        'direct_intro',
        'instagram_url',
        'linkedin_url',
        'youtube_url',
        'facebook_url',
        'pages_seo',
    ];

    protected $casts = [
        'preloader_active' => 'boolean',
        'pages_seo' => 'array',
    ];

    public static function current(): ?self
    {
        if (static::$resolved) {
            return static::$cached;
        }
        static::$resolved = true;
        try {
            static::$cached = static::first();
        } catch (\Throwable $e) {
            static::$cached = null;
        }
        return static::$cached;
    }

    public function seoFor(string $pageKey): array
    {
        $all = is_array($this->pages_seo) ? $this->pages_seo : [];
        return is_array($all[$pageKey] ?? null) ? $all[$pageKey] : [];
    }
}

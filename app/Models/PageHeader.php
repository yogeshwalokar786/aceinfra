<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageHeader extends Model
{
    protected $fillable = [
        'page_key',
        'breadcrumb_label',
        'title',
        'subtitle',
        'bg_image',
    ];

    public static function forPage(string $key, array $defaults): array
    {
        try {
            $row = static::where('page_key', $key)->first();
        } catch (\Throwable $e) {
            $row = null;
        }

        $bg = $row?->bg_image ?: ($defaults['bg_image'] ?? null);
        if ($bg && ! file_exists(public_path($bg))) {
            $bg = null;
        }

        return [
            'breadcrumb' => $row?->breadcrumb_label ?: ($defaults['breadcrumb'] ?? ''),
            'title' => $row?->title ?: ($defaults['title'] ?? ''),
            'subtitle' => $row?->subtitle ?: ($defaults['subtitle'] ?? ''),
            'bg_image' => $bg,
        ];
    }
}

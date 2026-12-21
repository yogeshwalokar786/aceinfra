<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectorSetting extends Model
{
    protected $table = 'director_settings';

    protected $fillable = [
        'is_active',
        'name',
        'role',
        'education',
        'photo',
        'eyebrow',
        'title',
        'quote',
        'note',
        'stat1_val',
        'stat1_label',
        'stat2_val',
        'stat2_label',
        'stat3_val',
        'stat3_label',
    ];

    protected $casts = [
        'is_active' => 'boolean',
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

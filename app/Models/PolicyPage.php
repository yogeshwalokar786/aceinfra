<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PolicyPage extends Model
{
    protected $table = 'policy_pages';

    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'effective_date',
        'content',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

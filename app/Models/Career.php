<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = [
        'title', 'department', 'department_label', 'description',
        'employment_type', 'location', 'experience', 'search_keywords',
        'is_active', 'sort_order',
    ];
}

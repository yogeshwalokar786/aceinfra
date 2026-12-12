<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug', 'name', 'category', 'status', 'location',
        'price', 'acres', 'sizes', 'approval', 'rera',
        'image', 'overview', 'sort_order',
    ];
}

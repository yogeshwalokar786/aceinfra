<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PressClipping extends Model
{
    protected $fillable = ['publication', 'published_date', 'title', 'image', 'sort_order'];
}

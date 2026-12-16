<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $fillable = [
        'career_id',
        'role_title',
        'full_name',
        'phone',
        'email',
        'experience',
        'resume_path',
        'note',
        'status',
    ];
}

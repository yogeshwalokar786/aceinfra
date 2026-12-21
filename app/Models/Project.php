<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug', 'name', 'category', 'status', 'location',
        'price', 'acres', 'sizes', 'approval', 'rera',
        'image', 'logo_image', 'brochure_path', 'approved_banks',
        'map_lat', 'map_lng', 'zoning_map_image',
        'plot_configs', 'amenities', 'growth_drivers',
        'connectivity', 'gallery_images',
        'meta_title', 'meta_description', 'meta_keywords', 'meta_robots',
        'canonical_url', 'og_title', 'og_description', 'og_image', 'schema_json',
        'overview', 'sort_order',
    ];

    protected $casts = [
        'plot_configs' => 'array',
        'amenities' => 'array',
        'growth_drivers' => 'array',
        'connectivity' => 'array',
        'gallery_images' => 'array',
    ];
}

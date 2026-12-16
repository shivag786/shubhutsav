<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use CmsModel;

    protected $fillable = ['title', 'slug', 'icon', 'short_description', 'description', 'image', 'meta_description', 'is_featured', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use CmsModel;

    protected $fillable = ['name', 'slug', 'tagline', 'short_description', 'description', 'image', 'layout', 'show_on_home', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'show_on_home' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

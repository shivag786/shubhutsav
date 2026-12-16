<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use CmsModel;

    protected $fillable = ['title', 'slug', 'subtitle', 'content', 'image', 'meta_description', 'show_in_footer', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'show_in_footer' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

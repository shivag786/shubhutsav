<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    use CmsModel;

    protected $fillable = ['gallery_category_id', 'title', 'image', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }
}

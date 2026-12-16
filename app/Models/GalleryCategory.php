<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class GalleryCategory extends Model
{
    use CmsModel;

    protected $fillable = ['name', 'slug', 'sort_order'];

    public function items()
    {
        return $this->hasMany(GalleryItem::class);
    }
}

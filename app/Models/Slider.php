<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use CmsModel;

    protected $fillable = ['title', 'image', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}

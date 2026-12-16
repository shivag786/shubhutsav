<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use CmsModel;

    protected $fillable = ['name', 'event', 'message', 'rating', 'photo', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function getInitialsAttribute(): string
    {
        preg_match_all('/\b\p{L}/u', $this->name, $m);

        return mb_strtoupper(mb_substr(implode('', $m[0]), 0, 2));
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return img_url($this->photo);
    }
}

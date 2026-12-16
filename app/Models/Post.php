<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use CmsModel;

    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'image', 'author', 'meta_description', 'published_at', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'published_at' => 'date'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($q)
    {
        return $q->where('is_active', true)->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderByDesc('published_at')->orderByDesc('id');
    }

    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200));
    }
}

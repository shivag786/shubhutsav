<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait CmsModel
{
    public function scopeActive(Builder $q): Builder
    {
        return $q->where($this->getTable().'.is_active', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy($this->getTable().'.sort_order')->orderBy($this->getTable().'.id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return img_url($this->image ?? null);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use CmsModel;

    protected $fillable = ['name', 'subtitle', 'price', 'price_note', 'guests', 'features', 'is_popular', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'is_popular' => 'boolean'];

    public function getFeatureListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->features))));
    }
}

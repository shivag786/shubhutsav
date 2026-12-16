<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use CmsModel;

    public const TYPES = [
        'stat' => 'Stats Counter',
        'check' => 'About Checklist',
        'ritual' => 'Rituals',
        'feature' => 'Why Choose Us',
        'step' => 'Process Steps',
        'badge' => 'Hero Badges',
    ];

    protected $fillable = ['type', 'title', 'description', 'icon', 'value', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public static function of(string $type)
    {
        return static::active()->where('type', $type)->ordered()->get();
    }
}

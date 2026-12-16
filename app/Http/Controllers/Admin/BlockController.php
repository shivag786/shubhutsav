<?php

namespace App\Http\Controllers\Admin;

use App\Models\Block;

class BlockController extends CrudController
{
    protected string $model = Block::class;

    protected string $route = 'blocks';

    protected string $title = 'Content Blocks';

    protected string $singular = 'Block';

    protected string $icon = 'fa-solid fa-cubes';

    protected string $description = 'Stats, hero badges, about checklist, rituals, "Why choose us" cards and process steps.';

    protected array $filters = ['type' => Block::TYPES];

    protected function fields(): array
    {
        return [
            ['name' => 'type', 'label' => 'Section', 'type' => 'select', 'options' => Block::TYPES, 'rules' => 'required|in:'.implode(',', array_keys(Block::TYPES)), 'col' => 4, 'default' => request('type', 'feature')],
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|max:255', 'col' => 5],
            ['name' => 'icon', 'label' => 'Icon', 'type' => 'icon', 'rules' => 'nullable|max:100', 'col' => 3, 'default' => 'fa-solid fa-star'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|max:1000'],
            ['name' => 'value', 'label' => 'Value (stats only)', 'type' => 'text', 'rules' => 'nullable|max:50', 'col' => 4, 'help' => 'e.g. 1200+ or 98%'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 4],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 4],
        ];
    }

    protected function columns(): array
    {
        return [['icon', 'Icon', 'icon'], ['title', 'Title'], ['type', 'Section', 'badge'], ['value', 'Value'], ['is_active', 'Active', 'toggle']];
    }
}

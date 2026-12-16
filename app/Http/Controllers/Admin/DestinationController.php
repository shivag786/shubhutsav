<?php

namespace App\Http\Controllers\Admin;

use App\Models\Destination;

class DestinationController extends CrudController
{
    protected string $model = Destination::class;

    protected string $route = 'destinations';

    protected string $title = 'Destinations';

    protected string $singular = 'Destination';

    protected string $icon = 'fa-solid fa-map-location-dot';

    protected string $description = 'Destination wedding locations, each with its own page.';

    protected array $searchable = ['name', 'tagline'];

    protected ?string $slugFrom = 'name';

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'slug', 'label' => 'URL Slug', 'type' => 'text', 'col' => 3, 'help' => 'Blank = auto-generate'],
            ['name' => 'tagline', 'label' => 'Tagline', 'type' => 'text', 'rules' => 'nullable|max:255', 'col' => 3],
            ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea', 'rules' => 'nullable|max:500'],
            ['name' => 'description', 'label' => 'Full Description', 'type' => 'richtext'],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['name' => 'layout', 'label' => 'Home Grid Size', 'type' => 'select', 'options' => ['normal' => 'Normal (1×1)', 'big' => 'Big (2×2)', 'wide' => 'Wide (2×1)'], 'rules' => 'required|in:normal,big,wide', 'col' => 3, 'default' => 'normal'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 3],
            ['name' => 'show_on_home', 'label' => 'Show on Home', 'type' => 'checkbox', 'col' => 3, 'default' => true],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 3],
        ];
    }

    protected function columns(): array
    {
        return [['image', 'Image', 'image'], ['name', 'Name'], ['tagline', 'Tagline'], ['layout', 'Size', 'badge'], ['show_on_home', 'Home', 'toggle'], ['is_active', 'Active', 'toggle']];
    }
}

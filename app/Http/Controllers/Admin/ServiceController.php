<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;

class ServiceController extends CrudController
{
    protected string $model = Service::class;

    protected string $route = 'services';

    protected string $title = 'Services';

    protected string $singular = 'Service';

    protected string $icon = 'fa-solid fa-ring';

    protected string $description = 'Each service gets its own detail page and appears in the menu.';

    protected ?string $slugFrom = 'title';

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'slug', 'label' => 'URL Slug', 'type' => 'text', 'col' => 3, 'help' => 'Blank = auto-generate'],
            ['name' => 'icon', 'label' => 'Icon', 'type' => 'icon', 'rules' => 'required|max:100', 'col' => 3, 'default' => 'fa-solid fa-star'],
            ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea', 'rules' => 'nullable|max:500', 'help' => 'Shown on cards and as page subtitle.'],
            ['name' => 'description', 'label' => 'Full Description', 'type' => 'richtext'],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['name' => 'meta_description', 'label' => 'SEO Meta Description', 'type' => 'textarea', 'rules' => 'nullable|max:300'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 4],
            ['name' => 'is_featured', 'label' => 'Show on Home Page', 'type' => 'checkbox', 'col' => 4, 'default' => true],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 4],
        ];
    }

    protected function columns(): array
    {
        return [['image', 'Image', 'image'], ['icon', 'Icon', 'icon'], ['title', 'Title'], ['is_featured', 'Home', 'toggle'], ['is_active', 'Active', 'toggle']];
    }
}

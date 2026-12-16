<?php

namespace App\Http\Controllers\Admin;

use App\Models\GalleryCategory;

class GalleryCategoryController extends CrudController
{
    protected string $model = GalleryCategory::class;

    protected string $route = 'gallery-categories';

    protected string $title = 'Gallery Categories';

    protected string $singular = 'Category';

    protected string $icon = 'fa-solid fa-tags';

    protected string $description = 'Filter buttons shown above the gallery.';

    protected array $searchable = ['name'];

    protected ?string $slugFrom = 'name';

    protected function query()
    {
        return GalleryCategory::withCount('items');
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'col' => 3, 'help' => 'Blank = auto-generate'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 3],
        ];
    }

    protected function columns(): array
    {
        return [['name', 'Name'], ['slug', 'Slug'], ['items_count', 'Photos', 'badge']];
    }
}

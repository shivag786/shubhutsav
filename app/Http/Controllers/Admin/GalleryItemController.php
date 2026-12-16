<?php

namespace App\Http\Controllers\Admin;

use App\Models\GalleryCategory;
use App\Models\GalleryItem;

class GalleryItemController extends CrudController
{
    protected string $model = GalleryItem::class;

    protected string $route = 'gallery';

    protected string $title = 'Gallery';

    protected string $singular = 'Photo';

    protected string $icon = 'fa-solid fa-images';

    protected string $description = 'Portfolio photos. Upload a file or paste an image URL.';

    protected array $searchable = ['title'];

    public function __construct()
    {
        $this->filters = ['gallery_category_id' => $this->categories()];
    }

    private function categories(): array
    {
        return GalleryCategory::orderBy('sort_order')->pluck('name', 'id')->all();
    }

    protected function query()
    {
        return GalleryItem::with('category');
    }

    protected function fields(): array
    {
        return [
            ['name' => 'image', 'label' => 'Photo', 'type' => 'image', 'rules' => 'required'],
            ['name' => 'title', 'label' => 'Title / Alt Text', 'type' => 'text', 'rules' => 'nullable|max:255', 'col' => 6],
            ['name' => 'gallery_category_id', 'label' => 'Category', 'type' => 'select', 'options' => ['' => '— None —'] + $this->categories(), 'rules' => 'nullable|exists:gallery_categories,id', 'col' => 6],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 6],
        ];
    }

    protected function columns(): array
    {
        return [['image', 'Photo', 'image'], ['title', 'Title'], ['category.name', 'Category', 'badge'], ['is_active', 'Active', 'toggle']];
    }
}

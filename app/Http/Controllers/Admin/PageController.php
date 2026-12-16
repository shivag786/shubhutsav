<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;

class PageController extends CrudController
{
    protected string $model = Page::class;

    protected string $route = 'pages';

    protected string $title = 'Custom Pages';

    protected string $singular = 'Page';

    protected string $icon = 'fa-solid fa-file-lines';

    protected string $description = 'Extra pages like Privacy Policy or Terms, available at /your-slug.';

    protected ?string $slugFrom = 'title';

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|max:255', 'col' => 8],
            ['name' => 'slug', 'label' => 'URL Slug', 'type' => 'text', 'col' => 4, 'help' => 'Blank = auto-generate'],
            ['name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'text', 'rules' => 'nullable|max:255'],
            ['name' => 'content', 'label' => 'Content', 'type' => 'richtext'],
            ['name' => 'image', 'label' => 'Banner Image', 'type' => 'image'],
            ['name' => 'meta_description', 'label' => 'SEO Meta Description', 'type' => 'textarea', 'rules' => 'nullable|max:300'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 4],
            ['name' => 'show_in_footer', 'label' => 'Show in Footer', 'type' => 'checkbox', 'col' => 4, 'default' => true],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 4],
        ];
    }

    protected function columns(): array
    {
        return [['title', 'Title'], ['slug', 'URL', 'slug'], ['show_in_footer', 'Footer', 'toggle'], ['is_active', 'Active', 'toggle']];
    }
}

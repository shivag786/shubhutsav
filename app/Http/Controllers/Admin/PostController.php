<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class PostController extends CrudController
{
    protected string $model = Post::class;

    protected string $route = 'posts';

    protected string $title = 'Blog Posts';

    protected string $singular = 'Post';

    protected string $icon = 'fa-solid fa-newspaper';

    protected string $description = 'Articles, tips and real wedding stories.';

    protected array $searchable = ['title', 'category', 'excerpt'];

    protected ?string $slugFrom = 'title';

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|max:255', 'col' => 8],
            ['name' => 'slug', 'label' => 'URL Slug', 'type' => 'text', 'col' => 4, 'help' => 'Blank = auto-generate'],
            ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'rules' => 'nullable|max:100', 'col' => 4],
            ['name' => 'author', 'label' => 'Author', 'type' => 'text', 'rules' => 'nullable|max:100', 'col' => 4, 'default' => auth()->user()?->name],
            ['name' => 'published_at', 'label' => 'Publish Date', 'type' => 'date', 'rules' => 'nullable|date', 'col' => 4, 'default' => now()->toDateString()],
            ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'rules' => 'nullable|max:500'],
            ['name' => 'body', 'label' => 'Content', 'type' => 'richtext'],
            ['name' => 'image', 'label' => 'Cover Image', 'type' => 'image'],
            ['name' => 'meta_description', 'label' => 'SEO Meta Description', 'type' => 'textarea', 'rules' => 'nullable|max:300'],
            ['name' => 'is_active', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function columns(): array
    {
        return [['image', 'Cover', 'image'], ['title', 'Title'], ['category', 'Category', 'badge'], ['published_at', 'Date', 'date'], ['is_active', 'Published', 'toggle']];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;

class SliderController extends CrudController
{
    protected string $model = Slider::class;

    protected string $route = 'sliders';

    protected string $title = 'Hero Slides';

    protected string $singular = 'Slide';

    protected string $icon = 'fa-solid fa-panorama';

    protected string $description = 'Background images that rotate in the home page hero.';

    protected function fields(): array
    {
        return [
            ['name' => 'image', 'label' => 'Slide Image', 'type' => 'image', 'rules' => 'required', 'help' => 'Wide landscape image, ideally 1920px wide.'],
            ['name' => 'title', 'label' => 'Alt Text / Caption', 'type' => 'text', 'rules' => 'nullable|max:255', 'col' => 6],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 3],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 3],
        ];
    }

    protected function columns(): array
    {
        return [['image', 'Image', 'image'], ['title', 'Caption'], ['is_active', 'Active', 'toggle']];
    }
}

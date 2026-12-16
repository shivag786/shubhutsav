<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends CrudController
{
    protected string $model = Testimonial::class;

    protected string $route = 'testimonials';

    protected string $title = 'Testimonials';

    protected string $singular = 'Testimonial';

    protected string $icon = 'fa-solid fa-quote-left';

    protected string $description = 'Client reviews shown in the testimonial slider.';

    protected array $searchable = ['name', 'event', 'message'];

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Client Name', 'type' => 'text', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'event', 'label' => 'Event', 'type' => 'text', 'rules' => 'nullable|max:255', 'col' => 6, 'help' => 'e.g. Udaipur Destination Wedding'],
            ['name' => 'message', 'label' => 'Review', 'type' => 'textarea', 'rules' => 'required|max:2000'],
            ['name' => 'photo', 'label' => 'Photo (optional)', 'type' => 'image', 'help' => 'If empty, initials are shown.'],
            ['name' => 'rating', 'label' => 'Rating', 'type' => 'select', 'options' => [5 => '★★★★★ (5)', 4 => '★★★★ (4)', 3 => '★★★ (3)', 2 => '★★ (2)', 1 => '★ (1)'], 'rules' => 'required|integer|between:1,5', 'col' => 4, 'default' => 5],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 4],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 4],
        ];
    }

    protected function columns(): array
    {
        return [['name', 'Name'], ['event', 'Event'], ['rating', 'Rating', 'stars'], ['is_active', 'Active', 'toggle']];
    }
}

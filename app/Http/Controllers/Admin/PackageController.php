<?php

namespace App\Http\Controllers\Admin;

use App\Models\Package;

class PackageController extends CrudController
{
    protected string $model = Package::class;

    protected string $route = 'packages';

    protected string $title = 'Packages';

    protected string $singular = 'Package';

    protected string $icon = 'fa-solid fa-gift';

    protected string $description = 'Pricing plans shown on the home and packages pages.';

    protected array $searchable = ['name', 'subtitle'];

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Package Name', 'type' => 'text', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'text', 'rules' => 'nullable|max:255', 'col' => 6],
            ['name' => 'price', 'label' => 'Price', 'type' => 'text', 'rules' => 'required|max:100', 'col' => 4, 'help' => 'e.g. ₹7.5 L'],
            ['name' => 'price_note', 'label' => 'Price Note', 'type' => 'text', 'rules' => 'nullable|max:100', 'col' => 4, 'default' => '+ onwards'],
            ['name' => 'guests', 'label' => 'Guests Line', 'type' => 'text', 'rules' => 'nullable|max:100', 'col' => 4, 'help' => 'e.g. Up to 400 guests'],
            ['name' => 'features', 'label' => 'Features', 'type' => 'lines', 'help' => 'One feature per line.'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 4],
            ['name' => 'is_popular', 'label' => 'Highlight as Most Popular', 'type' => 'checkbox', 'col' => 4],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 4],
        ];
    }

    protected function columns(): array
    {
        return [['name', 'Name'], ['price', 'Price'], ['guests', 'Guests'], ['is_popular', 'Popular', 'toggle'], ['is_active', 'Active', 'toggle']];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;

class FaqController extends CrudController
{
    protected string $model = Faq::class;

    protected string $route = 'faqs';

    protected string $title = 'FAQs';

    protected string $singular = 'FAQ';

    protected string $icon = 'fa-solid fa-circle-question';

    protected string $description = 'Questions shown in the FAQ accordion.';

    protected array $searchable = ['question', 'answer'];

    protected function fields(): array
    {
        return [
            ['name' => 'question', 'label' => 'Question', 'type' => 'text', 'rules' => 'required|max:255'],
            ['name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rules' => 'required|max:3000'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 6],
        ];
    }

    protected function columns(): array
    {
        return [['question', 'Question'], ['is_active', 'Active', 'toggle']];
    }
}

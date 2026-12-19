<?php

namespace App\Http\Controllers\Admin;

use App\Models\Video;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class VideoController extends CrudController
{
    protected string $model = Video::class;

    protected string $route = 'videos';

    protected string $title = 'YouTube Videos';

    protected string $singular = 'Video';

    protected string $icon = 'fa-brands fa-youtube';

    protected string $description = 'YouTube videos shown on the home page. Just paste the video link.';

    protected array $searchable = ['youtube_url'];

    protected function fields(): array
    {
        return [
            [
                'name' => 'youtube_url', 'label' => 'YouTube Link', 'type' => 'text',
                'rules' => 'required|max:500',
                'help' => 'e.g. https://www.youtube.com/watch?v=XXXXXXXXXXX, https://youtu.be/XXXXXXXXXXX or a Shorts link',
            ],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 6],
        ];
    }

    protected function validated(Request $request, ?Model $item = null): array
    {
        $request->merge(['youtube_url' => trim((string) $request->input('youtube_url'))]);
        $request->validate(
            ['youtube_url' => ['nullable', 'regex:'.Video::YOUTUBE_PATTERN]],
            ['youtube_url.regex' => 'Please enter a valid YouTube video link.'],
        );

        return parent::validated($request, $item);
    }

    protected function columns(): array
    {
        return [['youtube_url', 'YouTube Link'], ['thumbnail', 'Preview', 'image'], ['is_active', 'Active', 'toggle']];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models;
use Illuminate\Http\Request;

/** Flips a boolean column from the list tables (AJAX switch). */
class ToggleController extends Controller
{
    private const MODELS = [
        'sliders' => Models\Slider::class,
        'services' => Models\Service::class,
        'blocks' => Models\Block::class,
        'destinations' => Models\Destination::class,
        'packages' => Models\Package::class,
        'gallery' => Models\GalleryItem::class,
        'testimonials' => Models\Testimonial::class,
        'faqs' => Models\Faq::class,
        'videos' => Models\Video::class,
        'posts' => Models\Post::class,
        'pages' => Models\Page::class,
    ];

    private const FIELDS = ['is_active', 'is_featured', 'show_on_home', 'is_popular', 'show_in_footer'];

    public function __invoke(Request $request, string $resource, int $id)
    {
        abort_unless(isset(self::MODELS[$resource]), 404);
        $field = $request->input('field', 'is_active');
        abort_unless(in_array($field, self::FIELDS, true), 422);

        $item = self::MODELS[$resource]::findOrFail($id);
        abort_unless(array_key_exists($field, $item->getAttributes()), 422);

        $item->{$field} = ! $item->{$field};
        $item->save();

        return response()->json(['value' => (bool) $item->{$field}]);
    }
}

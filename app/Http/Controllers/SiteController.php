<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Video;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'sliders' => Slider::active()->ordered()->get(),
            'services' => Service::active()->where('is_featured', true)->ordered()->take(8)->get(),
            'destinations' => Destination::active()->where('show_on_home', true)->ordered()->take(6)->get(),
            'videos' => Video::active()->ordered()->get(),
            ...$this->galleryData(12),
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('services.index', ['services' => Service::active()->ordered()->get()]);
    }

    public function service(Service $service)
    {
        abort_unless($service->is_active, 404);

        return view('services.show', [
            'service' => $service,
            'allServices' => Service::active()->ordered()->get(),
        ]);
    }

    public function destinations()
    {
        return view('destinations.index', ['destinations' => Destination::active()->ordered()->get()]);
    }

    public function destination(Destination $destination)
    {
        abort_unless($destination->is_active, 404);

        return view('destinations.show', [
            'destination' => $destination,
            'others' => Destination::active()->ordered()->get(),
        ]);
    }

    public function packages()
    {
        return view('pages.packages');
    }

    public function gallery()
    {
        return view('pages.gallery', $this->galleryData());
    }

    public function blog()
    {
        return view('blog.index', ['posts' => Post::published()->paginate(9)]);
    }

    public function post(Post $post)
    {
        abort_unless($post->is_active && (! $post->published_at || $post->published_at->lte(now())), 404);

        return view('blog.show', [
            'post' => $post,
            'recent' => Post::published()->where('id', '!=', $post->id)->take(4)->get(),
        ]);
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function page(Page $page)
    {
        abort_unless($page->is_active, 404);

        return view('pages.page', compact('page'));
    }

    public function enquiry(Request $request)
    {
        // Honeypot: bots fill the hidden "website" field
        if ($request->filled('website')) {
            return back();
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\s-]{10,20}$/'],
            'email' => 'nullable|email|max:150',
            'event_type' => 'nullable|string|max:120',
            'event_date' => 'nullable|date',
            'city' => 'nullable|string|max:120',
            'budget' => 'nullable|string|max:120',
            'message' => 'nullable|string|max:3000',
            'source' => 'nullable|string|max:120',
        ], ['phone.regex' => 'Please enter a valid phone number.']);

        $enquiry = Enquiry::create($data);

        $text = "*New Enquiry – ".setting('site_name')."*\n"
            ."Name: {$enquiry->name}\nPhone: {$enquiry->phone}\n"
            .'Event: '.($enquiry->event_type ?: '-')."\n"
            .'Date: '.($enquiry->event_date?->format('d M Y') ?: 'Not decided')."\n"
            .'City: '.($enquiry->city ?: '-')."\nBudget: ".($enquiry->budget ?: '-')."\n"
            .'Message: '.($enquiry->message ?: '-');

        return back()->with('enquiry_sent', ['name' => $enquiry->name, 'wa' => wa_link($text)]);
    }

    private function galleryData(?int $limit = null): array
    {
        return [
            'galleryCategories' => GalleryCategory::orderBy('sort_order')->orderBy('id')->get(),
            'galleryItems' => GalleryItem::with('category')->active()->ordered()->when($limit, fn ($q) => $q->take($limit))->get(),
        ];
    }
}

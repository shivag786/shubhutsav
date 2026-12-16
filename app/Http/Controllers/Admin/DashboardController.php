<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Enquiries per day for the last 14 days
        $from = now()->subDays(13)->startOfDay();
        $raw = Enquiry::where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupBy('d')->pluck('c', 'd');
        $chart = collect(range(0, 13))->map(function ($i) use ($from, $raw) {
            $day = $from->copy()->addDays($i);

            return ['label' => $day->format('d M'), 'short' => $day->format('d'), 'count' => (int) ($raw[$day->toDateString()] ?? 0)];
        });

        $byStatus = Enquiry::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('admin.dashboard', [
            'stats' => [
                ['New Enquiries', $byStatus['new'] ?? 0, 'fa-solid fa-bell', route('admin.enquiries.index', ['status' => 'new']), 'maroon'],
                ['Total Enquiries', Enquiry::count(), 'fa-solid fa-inbox', route('admin.enquiries.index'), 'gold'],
                ['Bookings', $byStatus['booked'] ?? 0, 'fa-solid fa-calendar-check', route('admin.enquiries.index', ['status' => 'booked']), 'green'],
                ['This Month', Enquiry::where('created_at', '>=', Carbon::now()->startOfMonth())->count(), 'fa-solid fa-chart-line', route('admin.enquiries.index'), 'blue'],
            ],
            'content' => [
                ['Services', Service::count(), 'fa-solid fa-ring', 'admin.services.index'],
                ['Destinations', Destination::count(), 'fa-solid fa-map-location-dot', 'admin.destinations.index'],
                ['Gallery Photos', GalleryItem::count(), 'fa-solid fa-images', 'admin.gallery.index'],
                ['Blog Posts', Post::count(), 'fa-solid fa-newspaper', 'admin.posts.index'],
                ['Testimonials', Testimonial::count(), 'fa-solid fa-quote-left', 'admin.testimonials.index'],
            ],
            'byStatus' => $byStatus,
            'chart' => $chart,
            'recent' => Enquiry::latest()->take(6)->get(),
            'upcoming' => Enquiry::whereNotNull('event_date')->where('event_date', '>=', today())
                ->whereIn('status', ['booked', 'contacted'])->orderBy('event_date')->take(5)->get(),
        ]);
    }
}

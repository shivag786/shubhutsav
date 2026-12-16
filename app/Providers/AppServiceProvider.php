<?php

namespace App\Providers;

use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        View::composer('layouts.app', function ($view) {
            $view->with([
                'navServices' => Service::active()->ordered()->get(['id', 'title', 'slug', 'icon']),
                'footerPages' => Page::active()->where('show_in_footer', true)->ordered()->get(['id', 'title', 'slug']),
            ]);
        });

        View::composer('admin.layouts.app', function ($view) {
            $view->with('newEnquiries', Enquiry::where('status', 'new')->count());
        });
    }
}

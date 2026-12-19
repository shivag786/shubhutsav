<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('profile', [Admin\AuthController::class, 'profile'])->name('profile');
        Route::put('profile', [Admin\AuthController::class, 'updateProfile'])->name('profile.update');

        Route::get('enquiries/export', [Admin\EnquiryController::class, 'export'])->name('enquiries.export');
        Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);

        Route::post('{resource}/{id}/toggle', [Admin\ToggleController::class, '__invoke'])->name('toggle');

        foreach ([
            'sliders' => Admin\SliderController::class,
            'services' => Admin\ServiceController::class,
            'blocks' => Admin\BlockController::class,
            'destinations' => Admin\DestinationController::class,
            'packages' => Admin\PackageController::class,
            'gallery-categories' => Admin\GalleryCategoryController::class,
            'gallery' => Admin\GalleryItemController::class,
            'testimonials' => Admin\TestimonialController::class,
            'faqs' => Admin\FaqController::class,
            'videos' => Admin\VideoController::class,
            'posts' => Admin\PostController::class,
            'pages' => Admin\PageController::class,
        ] as $name => $controller) {
            Route::resource($name, $controller)->except('show')->parameters([$name => 'id']);
        }
    });
});

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('about', 'about')->name('about');
    Route::get('services', 'services')->name('services.index');
    Route::get('services/{service}', 'service')->name('services.show');
    Route::get('destinations', 'destinations')->name('destinations.index');
    Route::get('destinations/{destination}', 'destination')->name('destinations.show');
    Route::get('packages', 'packages')->name('packages');
    Route::get('gallery', 'gallery')->name('gallery');
    Route::get('blog', 'blog')->name('blog.index');
    Route::get('blog/{post}', 'post')->name('blog.show');
    Route::get('faq', 'faq')->name('faq');
    Route::get('contact', 'contact')->name('contact');
    Route::post('enquiry', 'enquiry')->name('enquiry.store')->middleware('throttle:10,1');
    Route::get('{page}', 'page')->name('page'); // custom CMS pages, e.g. /privacy-policy — keep last
});

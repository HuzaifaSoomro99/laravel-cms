<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;

/**
 * Admin Login
 */
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\{
    BannerController,
    ContactController,
    CounterController,
    FaqController,
    MenuController,
    PageController,
    PostController,
    ServiceController,
    SettingController,
    TeamController,
    TestimonialController,
    MissionVisionController
};

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

    Route::resources([
        'banners'           => BannerController::class,
        'contacts'          => ContactController::class,
        'counters'          => CounterController::class,
        'faqs'              => FaqController::class,
        'menus'             => MenuController::class,
        'pages'             => PageController::class,
        'posts'             => PostController::class,
        'services'          => ServiceController::class,
        'settings'          => SettingController::class,
        'teams'             => TeamController::class,
        'testimonials'      => TestimonialController::class,
        'mission-visions'   => MissionVisionController::class,
    ]);

});


/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Frontend\{
    HomeController,
    AboutController,
    UserContactController,
    BlogController,
    UserServiceController
};

use App\Http\Controllers\NewsletterController;

/**
 * Newsletter
 */
Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->name('newsletter.store');

/**
 * Frontend Pages
 */
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/contact', [UserContactController::class, 'index'])->name('contact');

Route::get('/service', [UserServiceController::class, 'index'])->name('service');

Route::get('/blog', [BlogController::class, 'index'])->name('blog');

Route::get('/blog/{id}', [BlogController::class, 'show'])->name('post.show');
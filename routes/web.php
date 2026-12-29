<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Main Page Routes (Handled by PageController)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::view('/services', 'services')->name('services');
Route::get('/services/{slug}', [App\Http\Controllers\RealEstateServiceController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('services.show');

// Old real estate URLs now live under /services (permanent redirects keep SEO value)
Route::permanentRedirect('/real-estate-virtual-assistants', '/services');
Route::get('/real-estate-virtual-assistants/{slug}', [App\Http\Controllers\RealEstateServiceController::class, 'legacyRedirect'])
    ->where('slug', '[a-z0-9-]+');

// XML sitemap for search engines
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::view('/es', 'es.home')->name('es.home');
Route::view('/es/contacto', 'es.contact')->name('es.contact');
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('blog.show');
Route::view('/free-30-day-social-media-plan', 'free-plan')->name('free-plan');
Route::view('/how-we-grow-clients', 'how-we-grow')->name('how-we-grow');
Route::view('/inside-clouddextra', 'inside')->name('inside');
Route::view('/pricing', 'pricing')->name('pricing');
Route::view('/case-studies', 'case-studies')->name('case-studies');
Route::view('/video-editing-portfolio', 'video-portfolio')->name('video-portfolio');
Route::view('/reviews', 'reviews')->name('reviews');
Route::view('/trust-and-security', 'security')->name('security');


// Pages by client type, city and sample work (content in config/client-types.php, config/states.php and config/cities.php)
Route::get('/for/{slug}', function (string $slug) {
    $type = config("client-types.$slug");
    abort_unless(is_array($type), 404);

    return view('client-type', ['type' => $type, 'slugName' => $slug]);
})->where('slug', '[a-z-]+')->name('for');
Route::view('/real-estate-virtual-assistant', 'all-states')->name('all-states');
Route::get('/real-estate-virtual-assistant/{slug}', function (string $slug) {
    $city = config("states.$slug") ?? config("cities.$slug");
    abort_unless(is_array($city), 404);

    return view('city', ['city' => $city, 'slugName' => $slug]);
})->where('slug', '[a-z-]+')->name('city');
Route::view('/sample-work', 'sample-work')->name('sample-work');
Route::get('/join-our-team', [App\Http\Controllers\JobApplicationController::class, 'show'])->name('join');
Route::post('/join-our-team', [App\Http\Controllers\JobApplicationController::class, 'send'])->middleware('throttle:5,1')->name('join.send');
// Hidden until a reward is set in config/site.php
Route::get('/refer-an-agent', function () {
    $referral = config('site.referral');
    abort_unless($referral['reward'], 404);

    return view('referral', compact('referral'));
})->name('referral');

Route::post('/contact-send', [App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');

Route::view('/privacy-policy', 'privacy')->name('privacy');
Route::view('/terms-of-service', 'terms')->name('terms');
Route::view('/sms-terms', 'sms-terms')->name('sms-terms');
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


Route::post('/contact-send', [App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');

Route::view('/privacy-policy', 'privacy')->name('privacy');
Route::view('/terms-of-service', 'terms')->name('terms');
Route::view('/sms-terms', 'sms-terms')->name('sms-terms');
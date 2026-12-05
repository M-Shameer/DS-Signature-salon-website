<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Customer (public) pages. Every route has a name so views can use route('name').
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('services.show');
Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
Route::get('/team', [PageController::class, 'team'])->name('team.index');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery.index');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
// Contact form: max 3 messages per minute per IP address (stops flooding).
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:3,1,contact')
    ->name('contact.store');
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::get('/book/confirmed/{reference}', [BookingController::class, 'confirmed'])
    ->where('reference', '[A-Z0-9-]{4,20}')
    ->name('booking.confirmed');
Route::get('/my-booking', [BookingController::class, 'manage'])->name('booking.manage');
Route::get('/policies', [PageController::class, 'policies'])->name('policies');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

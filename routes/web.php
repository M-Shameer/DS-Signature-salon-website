<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReviewController;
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
// Booking form: max 5 tries per minute per IP. The JSON routes (free times, price) allow 60.
Route::post('/book', [BookingController::class, 'store'])
    ->middleware('throttle:5,1,booking')
    ->name('booking.store');
Route::get('/book/slots', [BookingController::class, 'slots'])
    ->middleware('throttle:60,1,booking-json')
    ->name('booking.slots');
Route::get('/book/price', [BookingController::class, 'price'])
    ->middleware('throttle:60,1,booking-json')
    ->name('booking.price');
Route::get('/book/confirmed/{reference}', [BookingController::class, 'confirmed'])
    ->where('reference', 'DS-[A-Z0-9]{12}')
    ->name('booking.confirmed');
Route::get('/my-booking', [BookingController::class, 'manage'])->name('booking.manage');
// Find and cancel need reference + phone. One shared counter: max 5 tries per minute per IP
// (stops guessing references). POST, so the phone number never appears in the URL.
Route::post('/my-booking', [BookingController::class, 'lookup'])
    ->middleware('throttle:5,1,booking-lookup')
    ->name('booking.lookup');
Route::post('/my-booking/cancel', [BookingController::class, 'cancel'])
    ->middleware('throttle:5,1,booking-lookup')
    ->name('booking.cancel');
// Customer review: only for a completed booking (reference + phone). Max 3 tries per minute per IP.
Route::get('/review', [ReviewController::class, 'create'])->name('review.create');
Route::post('/review', [ReviewController::class, 'store'])
    ->middleware('throttle:3,1,review')
    ->name('review.store');
Route::get('/policies', [PageController::class, 'policies'])->name('policies');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
// Short staff address: sends to the existing admin login page (admin auth is unchanged).
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login.redirect');

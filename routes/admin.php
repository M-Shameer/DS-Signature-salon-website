<?php

use App\Http\Controllers\Admin\ServiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\StaffController;

Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [
        AdminAuthController::class,
        'showLogin'
    ])->name('admin.login');

    Route::post('/admin/login', [
        AdminAuthController::class,
        'login'
    ])->middleware('throttle:5,1')
      ->name('admin.login.submit');

});

// Protected admin routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::post('/logout', [
            AdminAuthController::class,
            'logout'
        ])->name('logout');

        Route::get('/', [
            \App\Http\Controllers\Admin\DashboardController::class,
            'index'
        ])->name('dashboard');

    Route::resource('categories', CategoryController::class)
    ->except(['show']);
    Route::resource('services', ServiceController::class)
    ->except(['show']);
    Route::resource('packages', PackageController::class)
    ->except(['show']);
    Route::resource('offers', OfferController::class)
    ->except(['show']);
    Route::resource('staff', StaffController::class)
    ->except(['show']);

        Route::resource('staff-schedules', \App\Http\Controllers\Admin\StaffScheduleController::class)->parameters(['staff-schedules' => 'record'])->except(['show']);
        Route::resource('staff-leaves', \App\Http\Controllers\Admin\StaffLeaveController::class)->parameters(['staff-leaves' => 'record'])->except(['show']);
        Route::resource('business-hours', \App\Http\Controllers\Admin\BusinessHourController::class)->parameters(['business-hours' => 'record'])->except(['show']);
        Route::resource('closed-dates', \App\Http\Controllers\Admin\ClosedDateController::class)->parameters(['closed-dates' => 'record'])->except(['show']);
        Route::resource('gallery', \App\Http\Controllers\Admin\GalleryImageController::class)->parameters(['gallery' => 'record'])->except(['show']);
        Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class)->parameters(['testimonials' => 'record'])->except(['show']);
        Route::resource('faqs', \App\Http\Controllers\Admin\FaqController::class)->parameters(['faqs' => 'record'])->except(['show']);
        Route::get('appointments/slots', [\App\Http\Controllers\Admin\AppointmentController::class, 'slots'])->middleware('throttle:60,1')->name('appointments.slots');
        Route::resource('appointments', \App\Http\Controllers\Admin\AppointmentController::class)->parameters(['appointments'=>'booking'])->only(['index','create','store','show']);
        Route::patch('appointments/{booking}/status', [\App\Http\Controllers\Admin\AppointmentController::class,'status'])->name('appointments.status');
        Route::patch('appointments/{booking}/reschedule', [\App\Http\Controllers\Admin\AppointmentController::class,'reschedule'])->name('appointments.reschedule');
        Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class)->only(['index','show','update']);
        Route::resource('contact-messages', \App\Http\Controllers\Admin\ContactMessageController::class)->parameters(['contact-messages'=>'message'])->only(['index','show','update','destroy']);
        Route::get('activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class,'index'])->name('activity-logs.index');
        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class,'index'])->name('settings.index');
        Route::put('settings', [\App\Http\Controllers\Admin\SettingController::class,'update'])->name('settings.update');
    });

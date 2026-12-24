<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\BusinessHourController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClosedDateController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StaffLeaveController;
use App\Http\Controllers\Admin\StaffScheduleController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [
        AdminAuthController::class,
        'showLogin',
    ])->name('admin.login');

    Route::post('/admin/login', [
        AdminAuthController::class,
        'login',
    ])->middleware('throttle:20,1') // per-IP backstop; the 5/min email+IP lockout is in the controller
        ->name('admin.login.submit');

});

// Protected admin routes
Route::middleware(['auth', AuthenticateSession::class, 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::post('/logout', [
            AdminAuthController::class,
            'logout',
        ])->name('logout');

        Route::get('/', [
            DashboardController::class,
            'index',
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

        Route::resource('staff-schedules', StaffScheduleController::class)->parameters(['staff-schedules' => 'record'])->except(['show']);
        Route::resource('staff-leaves', StaffLeaveController::class)->parameters(['staff-leaves' => 'record'])->except(['show']);
        Route::resource('business-hours', BusinessHourController::class)->parameters(['business-hours' => 'record'])->except(['show']);
        Route::resource('closed-dates', ClosedDateController::class)->parameters(['closed-dates' => 'record'])->except(['show']);
        Route::resource('gallery', GalleryImageController::class)->parameters(['gallery' => 'record'])->except(['show']);
        Route::resource('testimonials', TestimonialController::class)->parameters(['testimonials' => 'record'])->except(['show']);
        Route::resource('faqs', FaqController::class)->parameters(['faqs' => 'record'])->except(['show']);
        Route::get('appointments/slots', [AppointmentController::class, 'slots'])->middleware('throttle:60,1')->name('appointments.slots');
        Route::resource('appointments', AppointmentController::class)->parameters(['appointments' => 'booking'])->only(['index', 'create', 'store', 'show']);
        Route::patch('appointments/{booking}/status', [AppointmentController::class, 'status'])->name('appointments.status');
        Route::patch('appointments/{booking}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
        Route::resource('customers', CustomerController::class)->only(['index', 'show', 'update']);
        Route::resource('contact-messages', ContactMessageController::class)->parameters(['contact-messages' => 'message'])->only(['index', 'show', 'update', 'destroy']);
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('account', [AccountController::class, 'update'])->middleware('throttle:5,1')->name('account.update');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });

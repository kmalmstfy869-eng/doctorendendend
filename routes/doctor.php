<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Doctor\PushSubscriptionController;
use App\Http\Controllers\Doctor\DoctorDashboardController;
use App\Http\Controllers\Doctor\DoctorProfileController;
use App\Http\Controllers\Doctor\DoctorReviewsController;
use App\Http\Controllers\Doctor\NotificationController;
use App\Http\Controllers\Doctor\SubscriptionController;
use App\Http\Controllers\Doctor\DoctorStatsController;
use App\Http\Controllers\User\JobsController;

Route::middleware(['auth', 'verified', 'doctor', 'load_doctor','redirect_admin','redirect_assistant'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        Route::get('/setting', [DoctorDashboardController::class, 'profiledoctor'])
            ->name('profile_doctor');

        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [DoctorProfileController::class, 'show'])
            ->name('profile.show');

        Route::get('/profile/edit', [DoctorProfileController::class, 'edit'])
            ->name('profile.edit');


        Route::put('/profile', [DoctorProfileController::class, 'update'])
            ->name('profile.update')->middleware('throttle:doctor-profile');

        Route::get('/jobs/create', [JobsController::class, 'createwithdoctor'])
            ->name('jobs.createwithdoctor')
            ->middleware(['loginverified', 'doctor_approved']);

        Route::post('/jobs', [JobsController::class, 'store'])
            ->name('jobs.store')
            ->middleware(['loginverified', 'doctor_approved', 'throttle:jobs']);

        Route::get('/jobs/{job}/edit', [JobsController::class, 'editwithdoctor'])
            ->name('jobs.editwithdoctor')->middleware('loginverified');

    Route::get('/jobs/{job}', [JobsController::class, 'showwithdoctor'])
        ->name('jobs.showwithdoctor')->middleware('loginverified');
        Route::resource('jobs', JobsController::class)
            ->only(['update', 'destroy'])
            ->middlewareFor(['update', 'destroy'], ['auth', 'throttle:jobs-manage']);

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::get('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])
            ->name('notifications.destroy')->middleware('throttle:doctor-notifications');

        Route::delete('/notifications', [NotificationController::class, 'destroyAll'])
            ->name('notifications.destroyAll')->middleware('throttle:doctor-notifications');


        Route::get('/reviews', [DoctorReviewsController::class, 'index'])
            ->middleware(['subscription:subscription','doctor_approved'])
            ->name('reviews');


        /*
        |--------------------------------------------------------------------------
        | PUSH SUBSCRIPTIONS
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/push-subscription/status',
            [PushSubscriptionController::class, 'status']
        )->name('push-subscription.status')->middleware('throttle:push-subscription');

        Route::post(
            '/push-subscription',
            [PushSubscriptionController::class, 'store']
        )->name('push-subscription.store')->middleware('throttle:push-subscription');

        Route::post(
            '/push-subscription/disable',
            [PushSubscriptionController::class, 'disable']
        )->name('push-subscription.disable')->middleware('throttle:push-subscription');

        Route::get('/clinic/help', function () {
            return view('doctor.dashboard.help.index');
        })->name('help');

        Route::get('/subscription', [SubscriptionController::class, 'index'])
                ->middleware('doctor_approved')
                ->name('subscription');

        Route::get('/stats', [DoctorStatsController::class, 'index'])
            ->middleware('doctor_approved')
            ->name('stats');
    });

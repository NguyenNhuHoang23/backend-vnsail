<?php

use App\Http\Controllers\Api\AboutController;
use App\Http\Controllers\Api\AdminAboutController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AdminBookingController;
use App\Http\Controllers\Api\AdminCategoryController;
use App\Http\Controllers\Api\AdminContactController;
use App\Http\Controllers\Api\AdminDestinationController;
use App\Http\Controllers\Api\AdminHomeController;
use App\Http\Controllers\Api\AdminNewsController;
use App\Http\Controllers\Api\AdminTourController;
use App\Http\Controllers\Api\AdminUploadController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ContactSubmissionController;
use App\Http\Controllers\Api\DestinationController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\OnePayController;
use App\Http\Controllers\Api\TourController;
use Illuminate\Support\Facades\Route;

Route::get('/tours', [TourController::class, 'index']);
Route::get('/tours/{slug}', [TourController::class, 'show']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);

Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{slug}', [NewsController::class, 'show']);

Route::get('/destinations', [DestinationController::class, 'index']);
Route::get('/destinations/{slug}', [DestinationController::class, 'show']);

Route::get('/contact', [ContactController::class, 'show']);
Route::get('/home', [HomeController::class, 'show']);
Route::get('/about', [AboutController::class, 'show']);

Route::post('/bookings/checkout', [BookingController::class, 'checkout']);
Route::post('/bookings/check', [BookingController::class, 'check'])
    ->middleware('throttle:booking-check');
Route::post('/contacts', [ContactSubmissionController::class, 'store'])
    ->middleware('throttle:contact-submit');

Route::match(['get', 'post'], '/payments/onepay/return', [OnePayController::class, 'return']);
Route::match(['get', 'post'], '/payments/onepay/ipn', [OnePayController::class, 'ipn']);
Route::get('/payments/onepay/status/{ref}', [OnePayController::class, 'status']);

Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::post('/logout', [AdminAuthController::class, 'logout']);
        Route::put('/password', [AdminAuthController::class, 'changePassword']);

        Route::post('/uploads/images', [AdminUploadController::class, 'images']);
        Route::post('/uploads/videos', [AdminUploadController::class, 'videos']);
        Route::apiResource('tours', AdminTourController::class);
        Route::apiResource('categories', AdminCategoryController::class);
        Route::apiResource('news', AdminNewsController::class);
        Route::apiResource('destinations', AdminDestinationController::class);

        Route::get('/contact', [AdminContactController::class, 'show']);
        Route::put('/contact', [AdminContactController::class, 'update']);

        Route::get('/home', [AdminHomeController::class, 'show']);
        Route::put('/home', [AdminHomeController::class, 'update']);

        Route::get('/about', [AdminAboutController::class, 'show']);
        Route::put('/about', [AdminAboutController::class, 'update']);

        Route::get('/bookings', [AdminBookingController::class, 'index']);
        Route::post('/bookings/delete-many', [AdminBookingController::class, 'destroyMany']);
        Route::delete('/bookings/all', [AdminBookingController::class, 'destroyAll']);
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show']);
        Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus']);
        Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy']);
    });
});





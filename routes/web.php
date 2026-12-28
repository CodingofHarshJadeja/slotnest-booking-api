<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StaffController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\SuperAdminOnly;
use App\Http\Controllers\MyBookingController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/services', [SiteController::class, 'services'])->name('services');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:5,1');

    Route::view('/forgot-password', 'auth.forgot')->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'email'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/book/{service}', [BookController::class, 'show'])->name('book');
    Route::post('/book/{service}', [BookController::class, 'store'])->name('book.store');
    Route::get('/my-bookings', [MyBookingController::class, 'index'])->name('bookings');
    Route::patch('/my-bookings/{booking}/cancel', [MyBookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/bookings/{booking}/cancel', [AdminController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::post('/services', [AdminController::class, 'store'])->name('services.store');
    Route::patch('/services/{service}', [AdminController::class, 'update'])->name('services.update');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'mark'])->name('bookings.status');
    Route::get('/walk-in', [AdminBookingController::class, 'create'])->name('walkin');
    Route::post('/walk-in', [AdminBookingController::class, 'store'])->name('walkin.store');

    Route::middleware(SuperAdminOnly::class)->group(function () {
        Route::get('/admins', [StaffController::class, 'index'])->name('admins');
        Route::post('/admins', [StaffController::class, 'store'])->name('admins.store');
        Route::delete('/admins/{user}', [StaffController::class, 'destroy'])->name('admins.destroy');
    });
});

Route::post('/logout', [AccountController::class, 'logout'])->middleware('auth')->name('logout');

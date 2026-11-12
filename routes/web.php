<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FieldController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Route Cetak Nota / Struk Booking (Bisa diakses Customer & Admin)
Route::middleware(['auth'])->group(function () {
    Route::get('/booking/{booking}/print', [CustomerBookingController::class, 'printTicket'])->name('booking.print');
});

// Group Route Customer (Must Login & Role: customer)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    
    // Modul Booking Customer
    Route::get('/booking/field/{field}', [CustomerBookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/field/{field}', [CustomerBookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{booking}', [CustomerBookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/upload', [CustomerBookingController::class, 'uploadPayment'])->name('booking.upload');
    Route::get('/my-bookings', [CustomerBookingController::class, 'index'])->name('booking.index');
});

// Group Route Admin (Must Login & Role: admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Route CRUD Lapangan Admin
    Route::resource('fields', FieldController::class);

    // Modul Kelola & Verifikasi Booking Admin
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [AdminBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [AdminBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
});

require __DIR__.'/auth.php';
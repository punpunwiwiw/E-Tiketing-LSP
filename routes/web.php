<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;

use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\TransaksiAdminController;


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin'])->name('login.post');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister'])->name('register.post');


/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


    /*
    |----------------------------
    | BOOKING (ORDER)
    |----------------------------
    */

    Route::get('/booking/{id}', [BookingController::class, 'show'])
        ->name('booking.show');

    Route::post('/booking/{id}', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/history', [BookingController::class, 'history'])
        ->name('booking.history');


    /*
    |----------------------------
    | PAYMENT (UPLOAD BUKTI)
    |----------------------------
    */

    Route::get('/payment/{id}', [PaymentController::class, 'create'])
        ->name('payment.create');

    Route::post('/payment/{id}', [PaymentController::class, 'store'])
        ->name('payment.store');
});


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware('auth')->group(function () {

    /*
    |----------------------------
    | SCHEDULE MANAGEMENT
    |----------------------------
    */

    Route::get('/schedules/create', [AdminScheduleController::class, 'create']);
    Route::post('/schedules/store', [AdminScheduleController::class, 'store']);

    Route::get('/schedules/edit/{id}', [AdminScheduleController::class, 'edit']);
    Route::post('/schedules/update/{id}', [AdminScheduleController::class, 'update']);

    Route::get('/schedules/delete/{id}', [AdminScheduleController::class, 'destroy']);


    /*
    |----------------------------
    | BOOKING MANAGEMENT
    |----------------------------
    */

    Route::get('/bookings', [AdminBookingController::class, 'index']);

    Route::post('/booking/{id}', [AdminBookingController::class, 'updateStatus'])
        ->name('admin.booking.updateStatus');


    /*
    |----------------------------
    | PAYMENT MANAGEMENT (REPLACE TRANSAKSI)
    |----------------------------
    */

    Route::get('/payments', [TransaksiAdminController::class, 'index'])
        ->name('admin.payments');

    Route::get('/payment/{id}', [TransaksiAdminController::class, 'show'])
        ->name('admin.payment.show');

    Route::post('/payment/{id}/approve', [TransaksiAdminController::class, 'approve'])
        ->name('admin.payment.approve');

    Route::post('/payment/{id}/reject', [TransaksiAdminController::class, 'reject'])
        ->name('admin.payment.reject');
});

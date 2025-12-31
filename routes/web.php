<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AdminLoanController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (login, register, logout, dll)
|--------------------------------------------------------------------------
*/
Auth::routes();

/*
|--------------------------------------------------------------------------
| USER & ADMIN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard USER
    Route::get('/dashboard', [HomeController::class, 'index'])
        ->name('dashboard');

    // USER - ajukan peminjaman
    Route::post('/loans', [LoanController::class, 'store'])
        ->name('loans.store');

    // CHAT peminjaman (USER & ADMIN)
    Route::get('/loan/detail/{id}', [ChatController::class, 'show'])
        ->name('loan.chat');

    Route::post('/loan/detail/{id}', [ChatController::class, 'store'])
        ->name('loan.chat.store');
});

/*
|--------------------------------------------------------------------------
| ADMIN (LOGIN + IS_ADMIN)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'is_admin'])
    ->group(function () {

        // Dashboard ADMIN
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD barang
        Route::resource('items', ItemController::class);

        // Manajemen peminjaman
        Route::get('/loans', [AdminLoanController::class, 'index'])
            ->name('admin.loans.index');

        Route::post('/loans/{id}/approve', [AdminLoanController::class, 'approve'])
            ->name('admin.loans.approve');

        Route::post('/loans/{id}/reject', [AdminLoanController::class, 'reject'])
            ->name('admin.loans.reject');

        Route::post('/loans/{id}/return', [AdminLoanController::class, 'returnItem'])
            ->name('admin.loans.return');
    });

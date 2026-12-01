<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::view('/orders', 'orders.create')->name('orders.create');

    Route::get('/modules/{module}', function (string $module) {
        if ($module === 'core-auth' && ! auth()->user()->hasRole('admin')) {
            abort(403, 'Hanya Admin yang dapat mengakses modul Core & Auth.');
        }
        return view('modules.placeholder', compact('module'));
    })->whereIn('module', [
        'core-auth', 'catalog', 'broadcast', 'installment', 'fulfillment', 'reporting',
    ])->name('modules.placeholder');
});

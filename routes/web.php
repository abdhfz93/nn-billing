<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customers
    Route::resource('customers', CustomerController::class)->except(['edit', 'update']);
    Route::post('customers/{customer}/stage1/complete', [CustomerController::class, 'completeStage1'])->name('customers.stage1.complete');

    // Contracts (nested under customers for create, standalone for show/list)
    Route::get('customers/{customer}/contracts/create', [ContractController::class, 'create'])->name('contracts.create');
    Route::post('customers/{customer}/contracts', [ContractController::class, 'store'])->name('contracts.store');
    Route::get('contracts', [ContractController::class, 'index'])->name('contracts.index');
    Route::get('contracts/{contract}', [ContractController::class, 'show'])->name('contracts.show');
    Route::post('contracts/{contract}/activate', [ContractController::class, 'activate'])->name('contracts.activate');

    // Subscriptions (nested under contracts)
    Route::get('contracts/{contract}/subscriptions/create', [SubscriptionController::class, 'create'])->name('subscriptions.create');
    Route::post('contracts/{contract}/subscriptions', [SubscriptionController::class, 'store'])->name('subscriptions.store');

    // Users (admin only)
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
});

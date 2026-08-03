<?php

use App\Http\Controllers\CryptoPriceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Auth::routes();

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('operations', OperationController::class);

Route::get('crypto-price', [CryptoPriceController::class, 'show'])->middleware('auth')->name('crypto-price.show');

<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Auth::routes(['register' => false]);

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('operations', OperationController::class);

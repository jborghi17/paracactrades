<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperationController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Auth::routes();

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('operations', OperationController::class);

// TEMPORAL: correr migraciones en un hosting sin acceso a SSH/terminal.
// Borrar esta ruta (y este comentario) apenas se use una vez.
Route::get('run-migrations-6a1cc0d0ed044363f9772db50538ca588359dd5c2b8de1e9', function () {
    Artisan::call('migrate', ['--force' => true]);

    return '<pre>'.e(Artisan::output()).'</pre>';
});

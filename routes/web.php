<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesaController;


Route::get('/', [DesaController::class, 'index'])->name('desa.index');
Route::get('/desa/{slug}', [DesaController::class, 'show'])->name('desa.show');

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });
});
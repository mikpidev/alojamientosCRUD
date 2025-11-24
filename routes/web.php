<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlojamientoController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/admin', function () {
    return view('admin');
})->middleware(['auth', 'verified'])->name('admin');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('alojamientos', AlojamientoController::class);
    Route::get('/alojamientos', [AlojamientoController::class, 'index'])->name('alojamientos.index');
    Route::post('/alojamientos/{id}/select', [AlojamientoController::class, 'select'])->name('alojamientos.select');
    Route::delete('/alojamientos/{id}/unselect', [AlojamientoController::class, 'unselect'])->name('alojamientos.unselect');

    Route::get('/account', [AlojamientoController::class, 'account'])->name('account');
});

Route::middleware(['auth', 'admin'])->get('/admin', [AlojamientoController::class, 'admin'])->name('admin');

Route::get('/profiles', [ProfileController::class, 'index'])->name('profiles.index');
Route::get('/profiles/r-users', [ProfileController::class, 'findRUsers'])->name('profiles.findRUsers');
    

require __DIR__.'/auth.php';

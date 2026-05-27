<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Productos
    Route::resource('products', ProductController::class);

    // Roles
    Route::resource('roles', RoleController::class)->except(['show']);

    // Movimientos
    Route::resource('movements', MovementController::class)
         ->except(['show', 'edit', 'update', 'destroy']);
    Route::post('movements/{movement}/approve', [MovementController::class, 'approve'])
         ->name('movements.approve');

});

require __DIR__.'/auth.php';
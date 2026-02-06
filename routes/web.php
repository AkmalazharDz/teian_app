<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeianController;

Route::get('/', function () {
    return redirect()->route('teians.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/teians', [TeianController::class, 'index'])->name('teians.index');
    Route::get('/teians/{id}', [TeianController::class, 'show'])->name('teians.show');
});

Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/teians/create', [TeianController::class, 'create'])->name('teians.create');
    Route::post('/teians', [TeianController::class, 'store'])->name('teians.store');
});

Route::middleware(['auth', 'role:manajer_bagian,pengawas'])->group(function () {
    Route::get('/teians/{id}/edit', [TeianController::class, 'edit'])->name('teians.edit');
    Route::put('/teians/{id}', [TeianController::class, 'update'])->name('teians.update');
    Route::delete('/teians/{id}', [TeianController::class, 'destroy'])->name('teians.destroy');
});

require __DIR__.'/auth.php';

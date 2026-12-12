<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JurnalController;   
use App\Http\Controllers\KelasController;     
use App\Http\Controllers\MapelController;   
use App\Http\Controllers\SiswaController;  
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('jurnal', JurnalController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('mapel', MapelController::class);
    Route::resource('siswa', SiswaController::class);
});

require __DIR__.'/auth.php';

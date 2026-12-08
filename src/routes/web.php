<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperadminMasterController;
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
});

// Master Data: khusus Superadmin
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/master/fakultas', [SuperadminMasterController::class, 'indexFakultas'])->name('master.fakultas');
    Route::post('/master/fakultas', [SuperadminMasterController::class, 'storeFakultas'])->name('master.fakultas.store');
    Route::get('/master/fakultas/{fakultas}/edit', [SuperadminMasterController::class, 'editFakultas'])->name('master.fakultas.edit');
    Route::put('/master/fakultas/{fakultas}', [SuperadminMasterController::class, 'updateFakultas'])->name('master.fakultas.update');
    Route::delete('/master/fakultas/{fakultas}', [SuperadminMasterController::class, 'destroyFakultas'])->name('master.fakultas.destroy');

    Route::get('/master/prodi', [SuperadminMasterController::class, 'indexProdi'])->name('master.prodi');
    Route::post('/master/prodi', [SuperadminMasterController::class, 'storeProdi'])->name('master.prodi.store');
    Route::get('/master/prodi/{prodi}/edit', [SuperadminMasterController::class, 'editProdi'])->name('master.prodi.edit');
    Route::put('/master/prodi/{prodi}', [SuperadminMasterController::class, 'updateProdi'])->name('master.prodi.update');
    Route::delete('/master/prodi/{prodi}', [SuperadminMasterController::class, 'destroyProdi'])->name('master.prodi.destroy');

    Route::get('/master/users', [SuperadminMasterController::class, 'indexUsers'])->name('master.users');
    Route::post('/master/users', [SuperadminMasterController::class, 'storeUser'])->name('master.users.store');
    Route::get('/master/users/{user}/edit', [SuperadminMasterController::class, 'editUser'])->name('master.users.edit');
    Route::put('/master/users/{user}', [SuperadminMasterController::class, 'updateUser'])->name('master.users.update');
    Route::delete('/master/users/{user}', [SuperadminMasterController::class, 'destroyUser'])->name('master.users.destroy');
});

require __DIR__.'/auth.php';

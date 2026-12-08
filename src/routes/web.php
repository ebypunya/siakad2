<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperadminMasterController;
use App\Http\Controllers\AcademicPeriodController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\CourseController;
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
});

Route::middleware(['auth', 'role:superadmin,dosen'])->group(function () {
    Route::get('/academic/grades', [GradeController::class, 'index'])->name('academic.grades');
    Route::post('/academic/grades', [GradeController::class, 'store'])->name('academic.grades.store');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/academic/khs', [GradeController::class, 'khs'])->name('academic.khs');
});

// Master Data: khusus Superadmin
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/academic/periods', [AcademicPeriodController::class, 'index'])->name('academic.periods');
    Route::post('/academic/periods', [AcademicPeriodController::class, 'store'])->name('academic.periods.store');
    Route::patch('/academic/periods/{period}/activate', [AcademicPeriodController::class, 'activate'])->name('academic.periods.activate');
    Route::delete('/academic/periods/{period}', [AcademicPeriodController::class, 'destroy'])->name('academic.periods.destroy');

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

Route::middleware(['auth', 'role:superadmin,admin_fakultas'])->group(function () {
    Route::get('/academic/courses', [CourseController::class, 'index'])->name('academic.courses');
    Route::post('/academic/courses', [CourseController::class, 'store'])->name('academic.courses.store');
    Route::get('/academic/courses/{course}/edit', [CourseController::class, 'edit'])->name('academic.courses.edit');
    Route::put('/academic/courses/{course}', [CourseController::class, 'update'])->name('academic.courses.update');
    Route::delete('/academic/courses/{course}', [CourseController::class, 'destroy'])->name('academic.courses.destroy');
});

require __DIR__.'/auth.php';

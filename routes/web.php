<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\MatiereController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Publicly accessible
Route::get('/', fn() => view('welcome'));
// Only logged-in users
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/classement', [DashboardController::class, 'classement'])->name('classement');
    Route::get('/etudiant/{id}/releve', [StudentController::class, 'releve'])->name('students.releve');
});
// Only admins
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/students/showDeleted', [StudentController::class, 'showDeleted'])->name('students.showDeleted');
    Route::get('/students/{id}/restore', [StudentController::class, 'restore'])->name('students.restore');
    Route::get('/students/admis', [StudentController::class, 'admis'])->name('students.admis');
    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('matieres', MatiereController::class);
});


require __DIR__.'/auth.php';    

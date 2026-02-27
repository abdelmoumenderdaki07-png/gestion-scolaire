<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students/showDeleted', [StudentController::class, 'showDeleted'])->name('students.showDeleted');
Route::get('/students/{id}/restore', [StudentController::class, 'restore'])->name('students.restore');
Route::get('/students/admis', [StudentController::class, 'admis'])->name('students.admis');
Route::get('/dashboard',[DashboardController::class,'dashboard'])->name('dashboard');
Route::get('/classement', [DashboardController::class,'classement'])->name('classement');
Route::resource('students',StudentController::class);
Route::resource('teachers',TeacherController::class);
Route::resource('matieres',MatiereController::class);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students/showDeleted', [StudentController::class, 'showDeleted'])->name('students.showDeleted');
Route::get('/students/{id}/restore', [StudentController::class, 'restore'])->name('students.restore');
Route::get('/students/admis', [StudentController::class, 'admis'])->name('students.admis');
Route::resource('students',StudentController::class);
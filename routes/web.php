<?php

use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/groups');
Route::resource('groups', GroupController::class);
Route::resource('groups.students', StudentController::class);

Route::get('/groups/{group}/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/groups/{group}/students', [StudentController::class, 'store'])->name('students.store');
Route::patch('/groups/{group}/toggle-active', [GroupController::class, 'toggleActive'])->name('groups.toggleActive');
Route::get('/groups/{group}/students/{student}', [StudentController::class, 'show'])->name('students.show');
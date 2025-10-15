<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentController::class, 'index'])->name('student.index');
Route::post('/student/create', [StudentController::class, 'studentCreate'])->name('student.create');
Route::get('/student/edit', [StudentController::class, 'studentEdit'])->name('student.edit');
Route::post('/student/update', [StudentController::class, 'studentUpdate'])->name('student.update');
Route::get('/student/show', [StudentController::class, 'studentShow'])->name('student.show');
Route::get('/student/delete', [StudentController::class, 'studentDelete'])->name('student.delete');
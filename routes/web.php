<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Bài 03 & 07: Product routes (CRUD)
Route::resource('products', ProductController::class);

// Bài 04: Student routes
Route::get('students', [StudentController::class, 'index'])->name('students.index');

// Bài 05: User routes (with Profile)
Route::get('users', [UserController::class, 'index'])->name('users.index');

// Bài 08: Report routes
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');


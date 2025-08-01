<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// Home route
Route::get('/', function () {
    return view('welcome');
});


Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

Route::get('/test-view', function () {
    return view('students.index', ['students' => []]);
});

Route::fallback(function () {
    abort(404, 'Page Not Found');
});

use App\Http\Controllers\FileUploadController;

Route::get('/upload', [FileUploadController::class, 'showForm'])->name('file.form');
Route::post('/upload', [FileUploadController::class, 'uploadFile'])->name('file.upload');

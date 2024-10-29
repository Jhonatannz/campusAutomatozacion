<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\ClassroomsController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\DocentController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::resource('academic', AcademicController::class);
Route::resource('classrooms', ClassroomsController::class);
Route::resource('course', CourseController::class);
Route::resource('subject', SubjectController::class);
Route::resource('semester', SemesterController::class);
Route::resource('docent', DocentController::class);
Route::resource('schedule', ScheduleController::class);



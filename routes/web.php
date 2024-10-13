<?php

use App\Http\Controllers\AcademicController;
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

Route::get('edit', function(){
    return view('segments/academic/edit');
});

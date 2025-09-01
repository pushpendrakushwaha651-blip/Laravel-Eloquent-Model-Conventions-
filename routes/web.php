<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PostController;



Route::get('/', function () {
    return view('welcome');
});

Route::resource('student', StudentController::class);
Route::resource('post', PostController::class);


Route::get('contact', [ContactController::class,'show']);



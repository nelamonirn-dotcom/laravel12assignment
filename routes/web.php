<?php

use App\Http\Controllers\BatchController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('/students', StudentController::class);
Route::resource('/batches', BatchController::class);
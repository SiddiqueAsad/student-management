<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return "Welcome to Laravel!";
})->name('home');



Route::get('/about', function () {
    return "Know more about us";
})->name('about');


Route::get('/student/{id}', function ($id) {
    return "Student ID : " . "$id";
})->name('student');




Route::get('/student/{id}/{name}', function ($id, $name) {
    return "Student ID : " . "$id" . "<br>Name : " . "$name";
})->name('student');


Route::get('/students', [StudentController::class, 'index']);
Route::get('/student', [StudentController::class, 'students']);

Route::get('/teachers', [TeacherController::class, 'index']);
Route::get('/teacher', [TeacherController::class, 'show']);
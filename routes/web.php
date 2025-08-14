<?php

use Illuminate\Support\Facades\Route;


Route::get('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/login/post', [\App\Http\Controllers\AuthController::class, 'loginPost'])->name('login.post');

Route::get('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'registerPost'])->name('register.post');



Route::middleware('auth')->group(function (){
    Route::get('/', [\App\Http\Controllers\TaskManager::class, 'listTask'])->name('home');

    Route::get('task/add', [\App\Http\Controllers\TaskManager::class, 'addTask'])->name('task.add');
    Route::post('task/add/post', [\App\Http\Controllers\TaskManager::class, 'addTaskPost'])->name('task.add.post');
    Route::get('task/status/{id}', [\App\Http\Controllers\TaskManager::class, 'updateTaskStatus'])->name('task.status.update');
    Route::get('task/delete/{id}', [\App\Http\Controllers\TaskManager::class, 'deleteTask'])->name('task.delete');

    Route::get('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
});


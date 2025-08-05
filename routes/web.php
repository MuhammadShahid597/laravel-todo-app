<?php

use App\Http\Controllers\Taskmanager;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
});
// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/login', [UserController::class, 'loginPost'])->name('login.Post');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/register', [UserController::class, 'register'])->name('register');
Route::post('/register', [UserController::class, 'registerPost'])->name('register.Post');


Route::middleware(['auth'])->group(function () {

    Route::get('/', function () {
        return view('welcome');
    })->name('home');


    Route::get('/', [Taskmanager::class, 'tasklist'])->name('home');


    Route::get('/tasks/list', [Taskmanager::class, 'tasklist'])->name('tasks.list');


    Route::get('/tasks/add', [Taskmanager::class, 'addtask'])->name('tasks.addform');


    Route::post('/tasks/add', [Taskmanager::class, 'addtaskpost'])->name('tasks.add');

    Route::get('/tasks/status/{id}', [Taskmanager::class, 'updateTaskStatus'])->name('tasks.status.update');

    Route::get('/tasks/delete/{id}', [Taskmanager::class, 'deleteTask'])->name('tasks.delete');
});

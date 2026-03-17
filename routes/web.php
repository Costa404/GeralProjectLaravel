<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EasterGiftController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UtilController;
use Illuminate\Support\Facades\Route;

// Rotas Base
Route::get('/', [UtilController::class, 'home'])->name('utils.home');
Route::fallback([UtilController::class, 'fallback']);

// ===========================

// users

// ===========================
Route::controller(UserController::class)->group(function () {
    Route::get('/users/all', 'all_users')->name('users.all');
    Route::get('/users/add', 'addUser')->name('users.add');
    Route::post('/users', 'store')->name('users.store');
    Route::get('/view_user/{id}', 'viewUser')->name('users.view');
    Route::get('/delete/{id}', 'deleteUser')->name('users.delete');
    Route::put('/users-update', 'updateUser')->name('users.update');
});

// ===========================

// tasks

// ===========================
Route::controller(TaskController::class)->group(function () {
    Route::get('/allTasks', 'allTasks')->name('tasks.all')->middleware('auth');
    Route::get('/tasks/add', 'addTask')->name('tasks.add');
    Route::get('/tasks/{id}', 'view')->name('tasks.view');
    Route::get('/tasks/delete/{id}', 'destroy')->name('tasks.delete');
    Route::post('/tasks', 'store')->name('tasks.store');
    Route::put('/tasks-update', 'updateTask')->name('tasks.update');
});

// ===========================

// easter_gifts

// ===========================



Route::controller(EasterGiftController::class)->group(function () {
    Route::get('/gifts', 'allGifts')->name('easter_gifts.all');
    Route::get('/gifts/add', 'addGift')->name('easter_gifts.add');
    Route::get('/gifts/{id}', 'view')->name('easter_gifts.view');
    Route::post('/gifts', 'store')->name('easter_gifts.store');
    Route::get('/gifts/delete/{id}', 'destroy')->name('easter_gifts.delete');
    Route::put('/gifts-update', 'updateGift')->name('easter_gifts.update');
});
// ===========================

// easter_gifts

// ===========================

Route::get('/dashboard', [DashboardController::class, 'index']) // Alterado aqui
    ->name('dashboard.index')
    ->middleware('auth');

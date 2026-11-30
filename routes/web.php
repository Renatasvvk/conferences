<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ConferenceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/admin', [HomeController::class, 'admin'])->name('admin.home');

Route::prefix('client')->name('client.')->group(function () {
    Route::get('/conferences', [ClientController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/{id}', [ClientController::class, 'show'])->whereNumber('id')->name('conferences.show');
    Route::post('/conferences/{id}/register', [ClientController::class, 'register'])->whereNumber('id')->name('conferences.register');
});

Route::prefix('employee')->name('employee.')->group(function () {
    Route::get('/conferences', [EmployeeController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/{id}', [EmployeeController::class, 'show'])->whereNumber('id')->name('conferences.show');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->whereNumber('user')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->whereNumber('user')->name('users.update');

    Route::get('/conferences', [ConferenceController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/create', [ConferenceController::class, 'create'])->name('conferences.create');
    Route::post('/conferences', [ConferenceController::class, 'store'])->name('conferences.store');
    Route::get('/conferences/{id}', [ConferenceController::class, 'show'])->whereNumber('id')->name('conferences.show');
    Route::get('/conferences/{id}/edit', [ConferenceController::class, 'edit'])->whereNumber('id')->name('conferences.edit');
    Route::put('/conferences/{id}', [ConferenceController::class, 'update'])->whereNumber('id')->name('conferences.update');
    Route::delete('/conferences/{id}', [ConferenceController::class, 'destroy'])->whereNumber('id')->name('conferences.destroy');
});

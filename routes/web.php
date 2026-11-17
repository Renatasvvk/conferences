<?php

use App\Http\Controllers\HomeController;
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

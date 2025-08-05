<?php

use App\Http\Controllers\ResetController;
use App\Http\Controllers\Web\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

//? This route is used to manipulate the database
Route::get('/reset', [ResetController::class, 'RunMigrations'])->name('reset');

Route::fallback(function () {
    return view('errors.404');
});

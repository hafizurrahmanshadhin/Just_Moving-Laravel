<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

route::get('/register', [RegisterController::class, 'RegistrationPage'])->name('registerPage');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::get('/login', [LoginController::class, 'LoginPage'])->name('loginPage');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::post('/logout', [LogoutController::class, 'logout'])->middleware('JWT_Auth');

Route::get('/forgot-password', [PasswordResetController::class, 'ForgotPasswordPage'])->name('forgot.password');
Route::post('/send-otp', [PasswordResetController::class, 'SendOtpToEmail']);

Route::get('/verify-otp', [PasswordResetController::class, 'VerifyOTPPage'])->name('verify-otp');
Route::post('/verify-otp', [PasswordResetController::class, 'VerifyOTP']);

Route::get('/reset-password', [PasswordResetController::class, 'ResetPasswordPage']);
Route::post('/reset-password', [PasswordResetController::class, 'ResetPassword']);

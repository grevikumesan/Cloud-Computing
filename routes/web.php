<?php

use App\Http\Controllers\SupabaseAuthController;
use App\Http\Controllers\TicketRegistrationController;
use Illuminate\Support\Facades\Route;

Route::view('/privacy', 'privacy')->name('privacy');

Route::get('/login', [SupabaseAuthController::class, 'create'])->name('login');
Route::post('/login', [SupabaseAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
Route::post('/register', [SupabaseAuthController::class, 'register'])->middleware('throttle:10,1')->name('register');
Route::get('/auth/google', [SupabaseAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/callback', [SupabaseAuthController::class, 'callback'])->name('auth.callback');
Route::post('/logout', [SupabaseAuthController::class, 'logout'])->name('logout');

Route::middleware('supabase.auth')->group(function () {
    Route::get('/', [TicketRegistrationController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketRegistrationController::class, 'store'])->middleware('throttle:5,1')->name('tickets.store');
});

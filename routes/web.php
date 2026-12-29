<?php

use App\Http\Controllers\{AuthController, EventController, RegistrationController, CategoryController};
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/mes-inscriptions', [RegistrationController::class, 'index'])->name('mine');
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');
    Route::delete('/events/{event}/register', [RegistrationController::class, 'destroy'])->name('events.unregister');
});
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {
    Route::resource('events', EventController::class)->except('index', 'show');
    Route::resource('categories', CategoryController::class)->only('index', 'store', 'update', 'destroy');
});
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

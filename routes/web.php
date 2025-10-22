<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

// Главная страница
Route::get('/', [HomeController::class, 'index']);

// Регистрация и авторизация
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Админ-панель
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/users', [AdminController::class, 'index'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/users', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/users/{user}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('admin.destroy');
});

<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::redirect('/', '/login');
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/tasks/filter', [DashboardController::class, 'tasksfilter'])->name('dashboard.tasks.filter');
    Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');
    Route::resource('categories', CategoryController::class);
    Route::get('/tasks/search', [TaskController::class, 'search'])->name('tasks.search');
    Route::resource('tasks', TaskController::class);
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/users/{user}/profile', [UserController::class, 'profileEdit'])->name('profile.user');
    Route::delete('/users/{user}', [UserController::class, 'delete'])->name('users.destroy');
    Route::put('/users/{user}/update-profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/users/change-password', [UserController::class, 'changePasswordForm'])->name('user.password.form');
    Route::post('/users/change-password', [UserController::class, 'passwordUpdate'])->name('user.password.update');
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authentication\LoginController;
use App\Http\Controllers\authentication\RegisterController;
use App\Http\Controllers\authentication\ForgetController;
use App\Http\Controllers\student\DashboardController;
use App\Http\Controllers\admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\admin\AccountController;
use App\Http\Controllers\admin\DepartmentController;
use App\Http\Controllers\admin\ErrorsController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/process-login', [LoginController::class, 'process_login'])->name('process_login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/process-register', [RegisterController::class, 'store'])->name('process_register');
Route::post('/register', [RegisterController::class, 'store']);
Route::get('/forget', [ForgetController::class, 'index'])->name('forget');

// Shared Authenticated Routes (Profile Management)
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Student Protected Routes
Route::middleware(['auth', 'active', 'student'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin Protected Routes
Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/charts', [AdminDashboardController::class, 'charts'])->name('charts');
    Route::get('/tables', [AdminDashboardController::class, 'tables'])->name('tables');
    Route::get('/light', [AdminDashboardController::class, 'light'])->name('light');
    Route::get('/static', [AdminDashboardController::class, 'static'])->name('static');

    // Account Management Module
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/create', [AccountController::class, 'create'])->name('accounts.create');
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');
    Route::get('/accounts/{account}/edit', [AccountController::class, 'edit'])->name('accounts.edit');
    Route::put('/accounts/{account}', [AccountController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy');
    Route::post('/accounts/{account}/activate', [AccountController::class, 'activate'])->name('accounts.activate');
    Route::post('/accounts/{account}/deactivate', [AccountController::class, 'deactivate'])->name('accounts.deactivate');

    // Department Management Module
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');
});

// Error Routes
Route::get('/error/404', [ErrorsController::class, 'notFound'])->name('errors.404');
Route::get('/error/401', [ErrorsController::class, 'forbidden'])->name('errors.401');
Route::get('/error/500', [ErrorsController::class, 'internalServerError'])->name('errors.500');





// routes/web.php
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AspirationController as AdminAspirationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\AspirationController as StudentAspirationController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Aspiration management
    Route::get('/aspirations', [AdminAspirationController::class, 'index'])->name('aspirations.index');
    Route::get('/aspirations/{aspiration}', [AdminAspirationController::class, 'show'])->name('aspirations.show');
    Route::post('/aspirations/{aspiration}/feedback', [AdminAspirationController::class, 'storeFeedback'])->name('aspirations.feedback');
    Route::put('/aspirations/{aspiration}/status', [AdminAspirationController::class, 'updateStatus'])->name('aspirations.status');
    
    // User management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

// Student routes
Route::middleware(['auth', 'role:siswa'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [StudentDashboardController::class, 'profile'])->name('profile');
    
    // Aspiration management
    Route::get('/aspirations', [StudentAspirationController::class, 'index'])->name('aspirations.index');
    Route::get('/aspirations/create', [StudentAspirationController::class, 'create'])->name('aspirations.create');
    Route::post('/aspirations', [StudentAspirationController::class, 'store'])->name('aspirations.store');
    Route::get('/aspirations/{aspiration}', [StudentAspirationController::class, 'show'])->name('aspirations.show');
});
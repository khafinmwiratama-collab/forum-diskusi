<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\AdminController;

// Home
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Thread Routes
Route::get('/threads', [ThreadController::class, 'index'])->name('threads.index');
Route::get('/threads/create', [ThreadController::class, 'create'])->middleware('auth')->name('threads.create');
Route::post('/threads', [ThreadController::class, 'store'])->middleware('auth')->name('threads.store');
Route::get('/threads/{thread}', [ThreadController::class, 'show'])->name('threads.show');
Route::delete('/threads/{thread}', [ThreadController::class, 'destroy'])->middleware(['auth', 'can.delete.threads'])->name('threads.destroy');

// Comment Routes
Route::post('/threads/{thread}/comments', [ThreadController::class, 'storeComment'])->middleware('auth')->name('threads.storeComment');
Route::delete('/comments/{comment}', [ThreadController::class, 'destroyComment'])->middleware(['auth', 'can.delete.comment'])->name('threads.destroyComment');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/threads', [AdminController::class, 'threadsManagement'])->name('threads');
    Route::delete('/threads/{thread}', [AdminController::class, 'deleteThread'])->name('deleteThread');
    Route::get('/comments', [AdminController::class, 'commentsManagement'])->name('comments');
    Route::delete('/comments/{comment}', [AdminController::class, 'deleteComment'])->name('deleteComment');
    Route::get('/users', [AdminController::class, 'usersManagement'])->name('users');
    Route::post('/users/{user}/role', [AdminController::class, 'changeRole'])->name('changeRole');
});

// Dashboard (keep for reference)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

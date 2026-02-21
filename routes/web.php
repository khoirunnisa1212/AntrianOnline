<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\QueueController;

// Halaman utama untuk pengguna
Route::get('/', function () {
    return view('queue');
});

// Queue API routes (public - GET requests)
Route::get('/api/queues', [QueueController::class, 'index']);
Route::get('/api/queues/current', [QueueController::class, 'current']);

// Queue API routes (with CSRF - for admin and forms)
Route::post('/api/queues', [QueueController::class, 'store']);
Route::post('/api/queues/next', [QueueController::class, 'next']);
Route::post('/api/queues/prev', [QueueController::class, 'prev']);
Route::post('/api/queues/reset', [QueueController::class, 'reset']);

// Admin routes (with web middleware for session)
Route::middleware('web')->group(function () {
    Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/queues', [AdminController::class, 'queues'])->name('admin.queues')->middleware('auth:admin');
});

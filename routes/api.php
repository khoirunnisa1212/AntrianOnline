<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QueueController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Queue API routes
Route::get('/queues', [QueueController::class, 'index']);
Route::post('/queues', [QueueController::class, 'store']);
Route::post('/queues/next', [QueueController::class, 'next']);
Route::post('/queues/prev', [QueueController::class, 'prev']);
Route::post('/queues/reset', [QueueController::class, 'reset']);
Route::get('/queues/current', [QueueController::class, 'current']);

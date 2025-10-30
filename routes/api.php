<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QueueController;
use App\Http\Controllers\Api\ServiceTypeController;
use App\Http\Controllers\Api\CounterController;

// Queue Management
Route::prefix('queues')->group(function () {
    Route::get('/', [QueueController::class, 'index']);
    Route::post('/', [QueueController::class, 'store']);
    Route::post('/call-next', [QueueController::class, 'callNext']);
    Route::patch('/{id}/complete', [QueueController::class, 'complete']);
    Route::get('/stats', [QueueController::class, 'stats']);
});

// Service Types
Route::get('/service-types', [ServiceTypeController::class, 'index']);

// Counters
Route::get('/counters', [CounterController::class, 'index']);
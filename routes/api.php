<?php

use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/config', function () {
    return response()->json([
        'reverb' => [
            'key' => config('broadcasting.connections.reverb.key'),
            // Use the host the client already reached this API on, so the
            // WebSocket connects to the same origin and avoids localhost/IPv6
            // resolution mismatches.
            'host' => request()->getHost(),
            'port' => (int) config('broadcasting.connections.reverb.options.port'),
            'scheme' => config('broadcasting.connections.reverb.options.scheme'),
        ],
    ]);
});

// Users
Route::get('/user', [UserController::class, 'index']);
Route::post('/user', [UserController::class, 'store']);
Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);

// Rooms
Route::get('/rooms', [RoomController::class, 'index']);
Route::post('/rooms', [RoomController::class, 'store']);
Route::get('/rooms/{room}', [RoomController::class, 'show']);
Route::get('/rooms/{room}/messages', [MessageController::class, 'index']);

// Messages
Route::post('/message', [MessageController::class, 'store']);
Route::post('/messages', [MessageController::class, 'store']);

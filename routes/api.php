<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SwipeController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Storage;

Route::name('api.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/user', function (Request $request) {
            return $request->user();
        })->name('user');

        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.photo.upload');
        Route::delete('/profile/photo/{id}', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');

        Route::post('/swipe', [SwipeController::class, 'swipe'])->name('swipe');
        Route::post('/swipe/rewind', [SwipeController::class, 'rewind'])->name('swipe.rewind');

        Route::post('/messages', [MessageController::class, 'send'])->name('messages.send');
        Route::get('/messages/{matchId}', [MessageController::class, 'list'])->name('messages.list');

        // Phone verification
        Route::post('/phone/request', [App\Http\Controllers\PhoneVerificationController::class, 'requestOtp'])->name('phone.request');
        Route::post('/phone/verify', [App\Http\Controllers\PhoneVerificationController::class, 'verifyOtp'])->name('phone.verify');

        // Block / Unblock
        Route::post('/block/{id}', [App\Http\Controllers\BlockController::class, 'block'])->name('block');
        Route::delete('/block/{id}', [App\Http\Controllers\BlockController::class, 'unblock'])->name('block.unblock');
        // Unmatch (delete match without blocking)
        Route::post('/unmatch/{id}', [App\Http\Controllers\BlockController::class, 'unmatch'])->name('unmatch');

        // Reports
        Route::post('/reports', [App\Http\Controllers\ReportController::class, 'store'])->name('reports.create');
    });
});

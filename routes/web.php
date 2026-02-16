<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PublishController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/analytics', [DashboardController::class, 'analytics'])->name('dashboard.analytics');

// Messages routes
Route::prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/{message}', [MessageController::class, 'show'])->name('show');
    Route::post('/sync', [MessageController::class, 'sync'])->name('sync');
    Route::post('/{message}/approve', [MessageController::class, 'approve'])->name('approve');
    Route::post('/{message}/reject', [MessageController::class, 'reject'])->name('reject');
    Route::post('/{message}/toggle-auto', [MessageController::class, 'toggleAutoPublish'])->name('toggle-auto');
    Route::post('/{message}/toggle-instagram', [MessageController::class, 'toggleInstagram'])->name('toggle-instagram');
    Route::put('/{message}/update-caption', [MessageController::class, 'updateCaption'])->name('update-caption');
    Route::post('/bulk/approve', [MessageController::class, 'bulkApprove'])->name('bulk-approve');
    Route::post('/bulk/reject', [MessageController::class, 'bulkReject'])->name('bulk-reject');
    Route::delete('/{message}', [MessageController::class, 'destroy'])->name('destroy');
});

// Publish routes
Route::prefix('publish')->name('publish.')->group(function () {
    Route::get('/queue', [PublishController::class, 'queue'])->name('queue');
    Route::post('/{message}', [PublishController::class, 'publish'])->name('single');
    Route::post('/bulk/publish', [PublishController::class, 'bulkPublish'])->name('bulk');
});

// Settings routes
Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::post('/', [SettingsController::class, 'update'])->name('update');
    Route::post('/test/telegram', [SettingsController::class, 'testTelegram'])->name('test-telegram');
    Route::post('/test/facebook', [SettingsController::class, 'testFacebook'])->name('test-facebook');
});

// Telegram media proxy route
Route::get('/telegram/media/{fileId}', [MessageController::class, 'getMedia'])->name('telegram.media');

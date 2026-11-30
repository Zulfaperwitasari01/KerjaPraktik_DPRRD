<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ArchiveController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DispositionController;
use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\LetterController;

// Test endpoint
Route::get('/test', function () {
    return response()->json([
        'message' => 'API Working'
    ]);
});

// Auth routes (public)
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// User routes
Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']); // Public
    Route::get('/me', [UserController::class, 'getCurrentUser'])->middleware('auth:sanctum');
    Route::get('/{id}', [UserController::class, 'show']); // Public
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [UserController::class, 'store']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
        Route::put('/me/profile', [UserController::class, 'updateProfile']);
    });
});

// Category routes
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/{id}', [CategoryController::class, 'show']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [CategoryController::class, 'store']);
        Route::put('/{id}', [CategoryController::class, 'update']);
        Route::delete('/{id}', [CategoryController::class, 'destroy']);
    });
});

// Archive routes (main feature - file upload)
// Archive routes
Route::prefix('archives')->group(function () {

    Route::get('/', [ArchiveController::class, 'index']);

    Route::get('/search', [ArchiveController::class, 'search']);

    Route::get(
        '/category/{categoryId}',
        [ArchiveController::class, 'getByCategory']
    );

    // Preview PDF
    Route::get(
        '/{id}/preview',
        [ArchiveController::class, 'preview']
    )->middleware('auth:sanctum');

    // Download file
    Route::get(
        '/{id}/download',
        [ArchiveController::class, 'download']
    )->middleware('auth:sanctum');

    // Detail arsip
    Route::get(
        '/{id}',
        [ArchiveController::class, 'show']
    );

    Route::middleware('auth:sanctum')->group(function () {

        Route::post(
            '/',
            [ArchiveController::class, 'store']
        );

        Route::post(
            '/{id}',
            [ArchiveController::class, 'update']
        );

        Route::delete(
            '/{id}',
            [ArchiveController::class, 'destroy']
        );

    });

});

// Disposition routes
Route::prefix('dispositions')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [DispositionController::class, 'index']);
    Route::get('/options', [DispositionController::class, 'options']);
    Route::get('/archive/{archiveId}', [DispositionController::class, 'getByArchive']);
    Route::post('/', [DispositionController::class, 'store']);
    Route::post('/{id}/attendance', [DispositionController::class, 'confirmAttendance']);
    Route::get('/{id}/attendance-photo', [DispositionController::class, 'attendancePhoto']);
    Route::get('/{id}/minutes', [DispositionController::class, 'minutesFile']);
    Route::put('/{id}', [DispositionController::class, 'update']);
    Route::delete('/{id}', [DispositionController::class, 'destroy']);
});

// Letters routes (Pembuat Surat, Kop & Alur ACC Divisi)
Route::prefix('letters')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [LetterController::class, 'index']);
    Route::get('/pending-acc', [LetterController::class, 'pendingAcc']);
    Route::get('/my-tracking', [LetterController::class, 'myTracking']);
    Route::get('/options', [LetterController::class, 'options']);
    Route::get('/hierarchy/{division}', [LetterController::class, 'getHierarchy']);
    Route::get('/{id}', [LetterController::class, 'show']);
    Route::post('/', [LetterController::class, 'store']);
    Route::post('/{id}', [LetterController::class, 'update']);
    Route::delete('/{id}', [LetterController::class, 'destroy']);
    Route::post('/{id}/approve', [LetterController::class, 'approve']);
    Route::post('/{id}/reject', [LetterController::class, 'reject']);
    Route::post('/{id}/archive', [LetterController::class, 'archive']);
});

// Activity Log routes
Route::prefix('logs')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [ActivityLogController::class, 'index']);
    Route::get('/user/{userId}', [ActivityLogController::class, 'getUserLogs']);
});
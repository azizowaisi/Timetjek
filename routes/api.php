<?php

use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\TimeEntryController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', function () {
        $user = request()->user();
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'personal_identity_number' => $user->personal_identity_number,
        ]);
    })->name('api.me');

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::get('/time-entries', [TimeEntryController::class, 'index']);
    Route::post('/time-entries/clock-in', [TimeEntryController::class, 'clockIn']);
    Route::post('/time-entries/clock-out/{timeEntry}', [TimeEntryController::class, 'clockOut']);
    Route::post('/time-entries', [TimeEntryController::class, 'store']);
    Route::put('/time-entries/{timeEntry}', [TimeEntryController::class, 'update']);
    Route::delete('/time-entries/{timeEntry}', [TimeEntryController::class, 'destroy']);
});

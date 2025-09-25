<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FoodDonationController;
use App\Http\Controllers\Api\OrganizationController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Auth routes (Breeze API)
require __DIR__.'/auth.php';

// Food donations
Route::get('/donations', [FoodDonationController::class, 'index']);
Route::get('/donations/{foodDonation}', [FoodDonationController::class, 'show']);
Route::post('/donations', [FoodDonationController::class, 'store'])->middleware('auth:sanctum');
Route::put('/donations/{foodDonation}', [FoodDonationController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/donations/{foodDonation}', [FoodDonationController::class, 'destroy'])->middleware('auth:sanctum');

// Assign to organization
Route::post('/donations/{foodDonation}/assign', [FoodDonationController::class, 'assign'])->middleware('auth:sanctum');

// Schedule pickup
Route::post('/donations/{foodDonation}/pickup', [FoodDonationController::class, 'schedulePickup'])->middleware('auth:sanctum');

// Update status
Route::post('/donations/{foodDonation}/status', [FoodDonationController::class, 'updateStatus'])->middleware('auth:sanctum');

// Organizations
Route::get('/organizations', [OrganizationController::class, 'index']);
Route::get('/organizations/{organization}', [OrganizationController::class, 'show']);
Route::post('/organizations', [OrganizationController::class, 'store'])->middleware('auth:sanctum');
Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])->middleware('auth:sanctum');

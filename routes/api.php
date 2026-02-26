<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\DisposalController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\DebugController;

// Debug Routes (for testing)
Route::post('/debug/test-login', [DebugController::class, 'testLogin']);
Route::get('/debug/echo', [DebugController::class, 'echo']);
Route::get('/debug/check-token', [DebugController::class, 'checkToken'])->middleware('auth:sanctum');

// Public Routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth Routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);
    Route::get('/user', [AuthController::class, 'getUser']);
    Route::put('/user', [AuthController::class, 'updateUser']);
    
    // Medicines Routes
    Route::apiResource('medicines', MedicineController::class);
    Route::get('/medicines/search/{query}', [MedicineController::class, 'search']);
    Route::post('/medicines/{id}/resolve', [MedicineController::class, 'resolveMedicine']);
    Route::get('/medicines/expiring/all', [MedicineController::class, 'getExpiringMedicines']);
    
    // Alerts Routes
    Route::apiResource('alerts', AlertController::class);
    Route::post('/alerts/refresh', [AlertController::class, 'refreshAlerts']);
    Route::post('/alerts/{id}/snooze', [AlertController::class, 'snoozeAlert']);
    Route::post('/alerts/{id}/resolve', [AlertController::class, 'resolveAlert']);
    Route::post('/alerts/{id}/disposal', [AlertController::class, 'showDisposalModal']);
    
    // Activities Routes
    Route::get('/activities', [ActivityController::class, 'index']);
    Route::post('/activities/log', [ActivityController::class, 'store']);
    Route::delete('/activities/clear', [ActivityController::class, 'clearAll']);
    
    // Disposal Routes
    Route::get('/disposal-logs', [DisposalController::class, 'index']);
    Route::post('/disposal-logs', [DisposalController::class, 'store']);
    
    // Reports Routes
    Route::get('/reports/dashboard', [ReportController::class, 'getDashboard']);
    Route::get('/reports/analytics', [ReportController::class, 'getAnalytics']);
    Route::get('/reports/disposal', [ReportController::class, 'getDisposalReport']);
    
    // Staff Routes (Admin only)
    Route::middleware('admin')->group(function () {
        Route::apiResource('staff', StaffController::class);
        Route::post('/staff/{staff}/toggle-status', [StaffController::class, 'toggleStatus']);
    });
});

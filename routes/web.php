<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\AlertsController;
use App\Http\Controllers\ReportsController;

// Public Routes
Route::get('/', [PageController::class, 'index']);
Route::middleware('guest')->group(function () {
    Route::get('/login', [PageController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    
    // Admin-only routes
    Route::middleware('admin')->group(function () {
        Route::get('/admin', [PageController::class, 'admin'])->name('admin');
        Route::get('/reports', [ReportsController::class, 'index'])->name('reports');
        Route::get('/reports/expiry/generate', [ReportsController::class, 'generateExpiryReport'])->name('reports.expiry.generate');
        Route::get('/reports/critical/items', [ReportsController::class, 'viewCriticalItems'])->name('reports.critical.items');
        Route::get('/reports/warning/items', [ReportsController::class, 'viewWarningItems'])->name('reports.warning.items');
        Route::get('/reports/financial/generate', [ReportsController::class, 'generateFinancialReport'])->name('reports.financial.generate');
        Route::get('/reports/stock/generate', [ReportsController::class, 'generateStockReport'])->name('reports.stock.generate');
        Route::get('/reports/performance/generate', [ReportsController::class, 'generatePerformanceReport'])->name('reports.performance.generate');
        Route::get('/reports/resolution/generate', [ReportsController::class, 'generateResolutionReport'])->name('reports.resolution.generate');
        Route::get('/reports/export/all', [ReportsController::class, 'exportAllReports'])->name('reports.export.all');
        Route::get('/reports/download-pdf', [ReportsController::class, 'downloadPDF'])->name('reports.download.pdf');
        
        // Staff management routes
        Route::get('/staff', [StaffController::class, 'index'])->name('staff');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{id}', [StaffController::class, 'update'])->name('staff.update');
        Route::post('/staff/{id}/update', [StaffController::class, 'update'])->name('staff.update.post');
        Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.delete');
        Route::post('/staff/{id}/delete', [StaffController::class, 'destroy'])->name('staff.delete.post');
        Route::post('/staff/{id}/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggle');
    });

    // Accessible to all authenticated users
    Route::get('/inventory', [MedicineController::class, 'index'])->name('inventory');
    Route::post('/inventory', [MedicineController::class, 'store'])->name('medicine.store');
    Route::post('/inventory/import', [MedicineController::class, 'import'])->name('medicine.import');
    Route::get('/inventory/template/download', [MedicineController::class, 'downloadTemplate'])->name('medicine.template');
    Route::post('/inventory/{id}/update', [MedicineController::class, 'update'])->name('medicine.update');
    Route::delete('/inventory/{id}', [MedicineController::class, 'destroy'])->name('medicine.delete');
    Route::post('/inventory/{id}/delete', [MedicineController::class, 'destroy'])->name('medicine.delete.post');
    Route::post('/inventory/{id}/adjust-stock', [MedicineController::class, 'adjustStock'])->name('medicine.adjust');
    Route::post('/inventory/{id}/resolve', [MedicineController::class, 'resolve'])->name('medicine.resolve');
    
    // Alerts routes
    Route::get('/alerts', [AlertsController::class, 'index'])->name('alerts');
    Route::post('/alerts/{id}/resolve', [AlertsController::class, 'resolve'])->name('alert.resolve');
    
    // Staff user views
    Route::get('/user', [PageController::class, 'nuser'])->name('nuser');
    Route::get('/user-inventory', [PageController::class, 'ninventory'])->name('ninventory');
    Route::get('/user-alerts', [PageController::class, 'nalerts'])->name('nalerts');
    
    // Pharmacist-specific resolve routes
    Route::post('/user-inventory/{id}/resolve', [MedicineController::class, 'resolvePharmacist'])->name('medicine.resolve.pharmacist');
    Route::post('/user-alerts/{id}/resolve', [AlertsController::class, 'resolvePharmacist'])->name('alert.resolve.pharmacist');
    
    // Profile routes
    Route::post('/profile/update', [PageController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/change-password', [PageController::class, 'changePassword'])->name('profile.change-password');
});

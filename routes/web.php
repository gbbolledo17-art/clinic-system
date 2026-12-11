<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\CensusController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- 1. LOGBOOK ---
    Route::get('/logbooks/print-options', [LogbookController::class, 'printOptions'])->name('logbooks.print-options');
    Route::get('/logbooks/print',         [LogbookController::class, 'print'])->name('logbooks.print');
    Route::get('/logbooks/export',        [LogbookController::class, 'export'])->name('logbooks.export'); 
    Route::get('/logbooks/create',        [LogbookController::class, 'create'])->name('logbooks.create');
    Route::post('/logbooks',              [LogbookController::class, 'store'])->name('logbooks.store');
    Route::get('/logbooks',               [LogbookController::class, 'index'])->name('logbooks.index');

    // --- 2. MEDICAL RECORDS ---
    Route::get('/medical-records', [PatientController::class, 'index'])->name('medical-records.index');
    Route::get('/medical-records/{patient}/blank', [MedicalRecordController::class, 'blankForm'])->name('records.blank');
    Route::get('/medical-records/{patient}/create', [MedicalRecordController::class, 'create'])->name('records.create');
    Route::post('/medical-records/{patient}', [MedicalRecordController::class, 'store'])->name('records.store');
    Route::get('/records/{record}', [MedicalRecordController::class, 'show'])->name('records.show');
    Route::get('/records/{record}/edit', [MedicalRecordController::class, 'edit'])->name('records.edit');
    Route::put('/records/{record}', [MedicalRecordController::class, 'update'])->name('records.update');
    Route::delete('/records/{record}', [MedicalRecordController::class, 'destroy'])->name('records.destroy');
    Route::get('/records/{record}/print', [MedicalRecordController::class, 'print'])->name('records.print');

    // --- 3. MANAGEMENT (Add + Bulk Import) ---
    Route::get('/manage', [PatientController::class, 'manage'])->name('patients.manage');
    Route::get('/patients/import/form', [PatientController::class, 'importForm'])->name('patients.import.form');
    Route::post('/patients/import', [PatientController::class, 'import'])->name('patients.import');
    Route::get('/patients/import/template', [PatientController::class, 'downloadTemplate'])->name('patients.template');
    Route::resource('patients', PatientController::class);
    Route::get('/patients/{patient}/print-profile', [PatientController::class, 'printProfile'])->name('patients.print-profile');

    // --- 4. REPORTS ---
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');

    // --- 5. DAILY MEDICAL CENSUS ---
    Route::get('/census', [CensusController::class, 'index'])->name('census.index');
    Route::get('/census/print', [CensusController::class, 'print'])->name('census.print');
    Route::get('/census/export', [CensusController::class, 'export'])->name('census.export');

    // Inventory Routes
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/print', [InventoryController::class, 'print'])->name('inventory.print');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');

    Route::get('/inventory/{medicine}/batch/create', [InventoryController::class, 'createBatch'])->name('inventory.batch.create');
    Route::post('/inventory/{medicine}/batch', [InventoryController::class, 'storeBatch'])->name('inventory.batch.store');
        // Edit Inventory Batch
    Route::get('/inventory/batch/{batch}/edit', [InventoryController::class, 'editBatch'])->name('inventory.batch.edit');
    Route::put('/inventory/batch/{batch}', [InventoryController::class, 'updateBatch'])->name('inventory.batch.update');
        // Delete Inventory Batch
    Route::delete('/inventory/batch/{batch}', [InventoryController::class, 'destroyBatch'])->name('inventory.batch.destroy');
        // Delete Entire Medicine
    Route::delete('/inventory/{medicine}', [InventoryController::class, 'destroyMedicine'])->name('inventory.destroy');
        // Dispense Inventory
    Route::get('/inventory/{batch}/dispense', [InventoryController::class, 'dispense'])->name('inventory.dispense');
    Route::post('/inventory/{batch}/dispense', [InventoryController::class, 'storeDispense'])->name('inventory.dispense.store');
});
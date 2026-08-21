<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chart-data');
    
    Route::get('patients/{patient}/tab/{tab}', [PatientController::class, 'tabContent'])->name('patients.tab');
    Route::resource('patients', PatientController::class);
    
    Route::get('appointments/events', [App\Http\Controllers\AppointmentController::class, 'events'])->name('appointments.events');
    Route::resource('appointments', App\Http\Controllers\AppointmentController::class);
    Route::put('appointments/{appointment}/status', [App\Http\Controllers\AppointmentController::class, 'updateStatus'])->name('appointments.status');
    
    Route::post('medical-records', [App\Http\Controllers\MedicalRecordController::class, 'store'])->name('records.store');
    Route::get('medical-records/{record}/download', [App\Http\Controllers\MedicalRecordController::class, 'download'])->name('records.download');

    Route::get('reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/excel', [App\Http\Controllers\ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('reports/export/pdf', [App\Http\Controllers\ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

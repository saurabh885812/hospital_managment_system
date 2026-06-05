<?php

use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\DoctorPanelController;
use App\Http\Controllers\PublicAppointmentRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/appointment-requests', [PublicAppointmentRequestController::class, 'index']);
Route::post('/appointment-requests', [PublicAppointmentRequestController::class, 'store']);

Route::prefix('admin')->group(function (): void {
    Route::get('/session', [AdminPanelController::class, 'session']);
    Route::post('/login', [AdminPanelController::class, 'login']);
    Route::post('/logout', [AdminPanelController::class, 'logout']);
    Route::get('/appointment-requests', [AdminPanelController::class, 'appointmentRequests']);
});

Route::prefix('doctor')->group(function (): void {
    Route::get('/session', [DoctorPanelController::class, 'session']);
    Route::post('/login', [DoctorPanelController::class, 'login']);
    Route::post('/logout', [DoctorPanelController::class, 'logout']);
    Route::get('/requests', [DoctorPanelController::class, 'requests']);
    Route::get('/appointments', [DoctorPanelController::class, 'appointments']);
    Route::patch('/requests/{appointmentRequest}/schedule', [DoctorPanelController::class, 'schedule']);
});

Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*');

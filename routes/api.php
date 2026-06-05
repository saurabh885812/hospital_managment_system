<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\HospitalDataController;
use App\Http\Controllers\Api\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [HospitalDataController::class, 'dashboard']);
Route::get('/departments', [HospitalDataController::class, 'departments']);
Route::get('/doctors', [HospitalDataController::class, 'doctors']);

Route::apiResource('patients', PatientController::class);
Route::apiResource('appointments', AppointmentController::class)->only(['index', 'store', 'update', 'destroy']);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\DoctorApiController;
use App\Http\Controllers\Api\PatientApiController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working'
    ]);
});

Route::get('/appointments', [AppointmentApiController::class, 'index']);
Route::get('/doctors', [DoctorApiController::class, 'index']);
Route::get('/patients', [PatientApiController::class, 'index']);
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DriverController;
use App\Http\Controllers\API\VehicleController;
use App\Http\Controllers\API\WorkshopController;
use App\Http\Controllers\API\LeaveController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Drivers
    Route::apiResource('drivers', DriverController::class);  // This will handle the standard CRUD routes
    Route::get('drivers/{driver}/workshops', [DriverController::class, 'workshops']);
    Route::get('drivers/{driver}/leaves', [DriverController::class, 'leaves']);
    Route::get('drivers/{driver}/payments', [DriverController::class, 'payments']);
    Route::get('drivers/{driver}/vehicles', [DriverController::class, 'vehicles']);
    Route::get('drivers/{driver}/stats', [DriverController::class, 'stats']);

    // Vehicles
    Route::apiResource('vehicles', VehicleController::class);
    Route::get('vehicles/{vehicle}/schedule', [VehicleController::class, 'schedule']);
    Route::get('vehicles/{vehicle}/drivers', [VehicleController::class, 'drivers']);
    Route::get('vehicles/{vehicle}/workshops', [VehicleController::class, 'workshops']);
    Route::post('vehicles/{vehicle}/availability', [VehicleController::class, 'updateAvailability']);

    // Workshops
    Route::apiResource('workshops', WorkshopController::class);
    Route::post('workshops/{workshop}/assign-driver', [WorkshopController::class, 'assignDriver']);
    Route::post('workshops/{workshop}/remove-driver/{driver}', [WorkshopController::class, 'removeDriver']);
    Route::post('workshops/{workshop}/attendance/{driver}', [WorkshopController::class, 'markAttendance']);
    Route::get('workshops/{workshop}/attendance', [WorkshopController::class, 'attendance']);
    Route::get('workshops/{workshop}/payments', [WorkshopController::class, 'payments']);

    // Leaves
    Route::apiResource('leaves', LeaveController::class);
    Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve']);
    Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject']);
    Route::get('leaves/driver/{driver}', [LeaveController::class, 'byDriver']);
    Route::get('leaves/status/{status}', [LeaveController::class, 'byStatus']);

    // Payments
    Route::apiResource('payments', PaymentController::class);
    Route::post('payments/{payment}/complete', [PaymentController::class, 'complete']);
    Route::post('payments/{payment}/cancel', [PaymentController::class, 'cancel']);
    Route::get('payments/driver/{driver}', [PaymentController::class, 'byDriver']);
    Route::get('payments/workshop/{workshop}', [PaymentController::class, 'byWorkshop']);
    Route::get('payments/status/{status}', [PaymentController::class, 'byStatus']);

    // Reports
    Route::prefix('reports')->group(function () {
        Route::get('attendance', [ReportController::class, 'attendance']);
        Route::get('payments', [ReportController::class, 'payments']);
        Route::get('vehicle-utilization', [ReportController::class, 'vehicleUtilization']);
        Route::get('driver-performance', [ReportController::class, 'driverPerformance']);
        Route::get('workshop-summary', [ReportController::class, 'workshopSummary']);
    });

    // Import/Export (if needed)
    // Route::post('/import/excel', [ImportController::class, 'importExcel']);
    // Route::get('/export/excel', [ExportController::class, 'exportExcel']);
});


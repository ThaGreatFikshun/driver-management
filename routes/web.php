<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\DriverController;
use App\Http\Controllers\API\VehicleController;
use App\Http\Controllers\API\WorkshopController;
use App\Http\Controllers\API\LeaveController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/dashboard');
});

// Authentication routes (if using Laravel's built-in auth)
// Auth::routes();

Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Drivers
    Route::resource('drivers', DriverController::class);
    Route::get('drivers/{driver}/profile', [DriverController::class, 'profile'])->name('drivers.profile');
    Route::get('drivers/{driver}/history', [DriverController::class, 'history'])->name('drivers.history');

    // Vehicles
    Route::resource('vehicles', VehicleController::class);
    Route::get('vehicles/{vehicle}/schedule', [VehicleController::class, 'schedule'])->name('vehicles.schedule');

    // Workshops
    Route::resource('workshops', WorkshopController::class);
    Route::get('workshops/{workshop}/attendance', [WorkshopController::class, 'attendance'])->name('workshops.attendance');
    Route::post('workshops/{workshop}/assign', [WorkshopController::class, 'assignDriver'])->name('workshops.assign');
    Route::post('workshops/{workshop}/attendance/{driver}', [WorkshopController::class, 'markAttendance'])->name('workshops.mark-attendance');

    // Leaves
    Route::resource('leaves', LeaveController::class);
    Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

    // Payments
    Route::resource('payments', PaymentController::class);
    Route::post('payments/{payment}/process', [PaymentController::class, 'process'])->name('payments.process');

    // Reports
    Route::prefix('reports')->group(function () {
        Route::get('attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('payments', [ReportController::class, 'payments'])->name('reports.payments');
        Route::get('vehicles', [ReportController::class, 'vehicles'])->name('reports.vehicles');
        Route::get('drivers', [ReportController::class, 'drivers'])->name('reports.drivers');
        Route::get('workshops', [ReportController::class, 'workshops'])->name('reports.workshops');
    });

    // Import/Export
    // Route::get('import', [ImportController::class, 'show'])->name('import.show');
    // Route::post('import', [ImportController::class, 'import'])->name('import.process');
    // Route::get('export', [ExportController::class, 'export'])->name('export');
});

// Fallback route for Vue.js frontend (if using SPA)
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
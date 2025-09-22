<?php

namespace App\Http\Controllers\API;

use App\Models\Driver;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DriverController extends Controller
{
    // Retrieve all drivers
    public function index()
    {
        $drivers = Driver::with(['user', 'vehicles', 'workshops']) // Eager load related models
                         ->withCount(['workshops', 'leaves'])
                         ->get()
                         ->map(function ($driver) {
                             // Ensure total earnings are dynamically calculated via accessor
                             $driver->total_earnings = $driver->total_earnings; 
                             return $driver;
                         });

        return response()->json([
            'data' => $drivers,
            'message' => 'Drivers retrieved successfully'
        ]);
    }

    // Store a new driver
    public function store(Request $request)
    {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'contact_info' => 'required|string|max:255',
            'license_number' => 'required|string|unique:drivers,license_number',
            'active' => 'boolean',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create a new driver
        $driver = Driver::create($validator->validated());

        return response()->json([
            'data' => $driver->load('user'),
            'message' => 'Driver created successfully'
        ], 201);
    }

    // Show driver details by ID
    public function show(Driver $driver)
    {
        // Eager load related data and calculate total earnings dynamically
        $driver->load(['user', 'workshops', 'vehicles', 'leaves']);
        $driver->total_earnings = $driver->total_earnings; // Dynamically calculated via accessor

        return response()->json([
            'data' => $driver,
            'message' => 'Driver retrieved successfully'
        ]);
    }

    // Update driver details
    public function update(Request $request, Driver $driver)
    {
        // Validate request data for update
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'contact_info' => 'sometimes|required|string|max:255',
            'license_number' => 'sometimes|required|string|unique:drivers,license_number,' . $driver->id,
            'active' => 'boolean',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update the driver with the validated data
        $driver->update($validator->validated());

        return response()->json([
            'data' => $driver->fresh(),
            'message' => 'Driver updated successfully'
        ]);
    }

    // Delete a driver
    public function destroy(Driver $driver)
    {
        $driver->delete();

        return response()->json([
            'message' => 'Driver deleted successfully'
        ]);
    }

    // Retrieve workshops associated with a specific driver
    public function workshops(Driver $driver)
    {
        $workshops = $driver->workshops()
                          ->with(['vehicles'])
                          ->orderBy('date', 'desc')
                          ->paginate(10);

        return response()->json([
            'data' => $workshops,
            'message' => 'Driver workshops retrieved successfully'
        ]);
    }

    // Retrieve leaves associated with a specific driver
    public function leaves(Driver $driver)
    {
        $leaves = $driver->leaves()
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);

        return response()->json([
            'data' => $leaves,
            'message' => 'Driver leaves retrieved successfully'
        ]);
    }

    // Retrieve payments associated with a specific driver
    public function payments(Driver $driver)
    {
        $payments = $driver->payments()
                         ->orderBy('created_at', 'desc')
                         ->paginate(10);

        return response()->json([
            'data' => $payments,
            'message' => 'Driver payments retrieved successfully'
        ]);
    }

    // Retrieve stats for a specific driver
    public function stats(Driver $driver)
    {
        $stats = [
            'total_earnings' => $driver->total_earnings, // Make sure this is calculated dynamically
            'attendance_rate' => $driver->attendance_rate,
            'total_workshops' => $driver->workshops->count(),
            'upcoming_workshops' => $driver->workshops()->whereDate('date', '>=', now())->count(),
            'completed_workshops' => $driver->workshops()->whereDate('date', '<', now())->count(),
            'pending_leaves' => $driver->leaves()->where('status', 'pending')->count(),
        ];

        return response()->json([
            'data' => $stats,
            'message' => 'Driver stats retrieved successfully'
        ]);
    }

    // Toggle driver status (active/inactive)
    public function toggleStatus(Driver $driver)
    {
        $driver->update([
            'active' => !$driver->active
        ]);

        return response()->json([
            'data' => $driver,
            'message' => 'Driver status updated successfully'
        ]);
    }

    // Retrieve detailed stats (e.g. total leaves, total payments, etc.)
    public function detailedStats(Driver $driver)
    {
        $stats = [
            'total_leaves' => $driver->leaves->count(),
            'total_payments' => $driver->payments->sum('amount_paid'),
            'total_workshops' => $driver->workshops->count(),
            'completed_workshops' => $driver->workshops()->where('status', 'completed')->count(),
        ];

        return response()->json([
            'data' => $stats,
            'message' => 'Detailed driver stats retrieved successfully'
        ]);
    }
}

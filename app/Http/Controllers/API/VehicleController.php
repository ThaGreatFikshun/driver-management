<?php
// app/Http/Controllers/API/VehicleController.php
namespace App\Http\Controllers\API;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with(['drivers', 'workshops'])
                          ->get();

        return response()->json([
            'data' => $vehicles,
            'message' => 'Vehicles retrieved successfully'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'registration_number' => 'required|string|unique:vehicles,registration_number',
            'model' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $vehicle = Vehicle::create($validator->validated());

        return response()->json([
            'data' => $vehicle,
            'message' => 'Vehicle created successfully'
        ], 201);
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['drivers', 'workshops']);

        return response()->json([
            'data' => $vehicle,
            'message' => 'Vehicle retrieved successfully'
        ]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validator = Validator::make($request->all(), [
            'registration_number' => 'sometimes|required|string|unique:vehicles,registration_number,' . $vehicle->id,
            'model' => 'sometimes|required|string|max:255',
            'capacity' => 'sometimes|required|integer|min:1',
            'available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $vehicle->update($validator->validated());

        return response()->json([
            'data' => $vehicle->fresh(),
            'message' => 'Vehicle updated successfully'
        ]);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return response()->json([
            'message' => 'Vehicle deleted successfully'
        ]);
    }

    public function schedule(Vehicle $vehicle)
    {
        $schedule = $vehicle->workshops()
                          ->with(['drivers'])
                          ->orderBy('date')
                          ->paginate(10);

        return response()->json([
            'data' => $schedule,
            'message' => 'Vehicle schedule retrieved successfully'
        ]);
    }

    public function drivers(Vehicle $vehicle)
    {
        $drivers = $vehicle->drivers()
                         ->with(['user'])
                         ->paginate(10);

        return response()->json([
            'data' => $drivers,
            'message' => 'Vehicle drivers retrieved successfully'
        ]);
    }

    public function workshops(Vehicle $vehicle)
    {
        $workshops = $vehicle->workshops()
                           ->with(['drivers'])
                           ->orderBy('date', 'desc')
                           ->paginate(10);

        return response()->json([
            'data' => $workshops,
            'message' => 'Vehicle workshops retrieved successfully'
        ]);
    }

    public function updateAvailability(Request $request, Vehicle $vehicle)
    {
        $validator = Validator::make($request->all(), [
            'available' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $vehicle->update([
            'available' => $request->available
        ]);

        return response()->json([
            'data' => $vehicle,
            'message' => 'Vehicle availability updated successfully'
        ]);
    }

    public function availableVehicles()
    {
        $vehicles = Vehicle::available()
                          ->get();

        return response()->json([
            'data' => $vehicles,
            'message' => 'Available vehicles retrieved successfully'
        ]);
    }
}
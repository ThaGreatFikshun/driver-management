<?php
// app/Http/Controllers/API/WorkshopController.php
namespace App\Http\Controllers\API;

use App\Models\Workshop;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class WorkshopController extends Controller
{
    public function index()
    {
        $workshops = Workshop::with(['drivers', 'vehicles'])
                           ->withCount('drivers')
                           ->orderBy('date', 'desc')
                           ->paginate(10);

        return response()->json([
            'data' => $workshops,
            'message' => 'Workshops retrieved successfully'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'days' => 'required|integer|min:1',
            'budget' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'drivers' => 'required|array',
            'drivers.*.driver_id' => 'required|exists:drivers,id',
            'drivers.*.vehicle_id' => 'nullable|exists:vehicles,id',
            'drivers.*.amount_paid' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::transaction(function () use ($validator) {
            $workshop = Workshop::create($validator->validated());
            
            foreach ($validator->validated()['drivers'] as $driverData) {
                $workshop->drivers()->attach($driverData['driver_id'], [
                    'vehicle_id' => $driverData['vehicle_id'],
                    'amount_paid' => $driverData['amount_paid'],
                    'attended' => false
                ]);
            }
        });

        return response()->json([
            'message' => 'Workshop created successfully'
        ], 201);
    }

    public function show(Workshop $workshop)
    {
        $workshop->load(['drivers', 'vehicles', 'payments']);

        return response()->json([
            'data' => $workshop,
            'message' => 'Workshop retrieved successfully'
        ]);
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'date' => 'sometimes|required|date',
            'location' => 'sometimes|required|string|max:255',
            'days' => 'sometimes|required|integer|min:1',
            'budget' => 'sometimes|required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $workshop->update($validator->validated());

        return response()->json([
            'data' => $workshop->fresh(),
            'message' => 'Workshop updated successfully'
        ]);
    }

    public function destroy(Workshop $workshop)
    {
        $workshop->delete();

        return response()->json([
            'message' => 'Workshop deleted successfully'
        ]);
    }

    public function assignDriver(Request $request, Workshop $workshop)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($workshop->drivers()->where('driver_id', $validator->validated()['driver_id'])->exists()) {
            return response()->json([
                'message' => 'Driver is already assigned to this workshop'
            ], 422);
        }

        $workshop->drivers()->attach($validator->validated()['driver_id'], [
            'vehicle_id' => $validator->validated()['vehicle_id'],
            'amount_paid' => $validator->validated()['amount_paid'],
            'attended' => false
        ]);

        return response()->json([
            'message' => 'Driver assigned successfully'
        ]);
    }

    public function removeDriver(Workshop $workshop, Driver $driver)
    {
        $workshop->drivers()->detach($driver->id);

        return response()->json([
            'message' => 'Driver removed successfully'
        ]);
    }

    public function markAttendance(Request $request, Workshop $workshop, Driver $driver)
    {
        $validator = Validator::make($request->all(), [
            'attended' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $workshop->drivers()->updateExistingPivot($driver->id, [
            'attended' => $validator->validated()['attended']
        ]);

        return response()->json([
            'message' => 'Attendance updated successfully'
        ]);
    }

    public function attendance(Workshop $workshop)
    {
        $attendance = $workshop->drivers()
                             ->with(['vehicle'])
                             ->get()
                             ->map(function($driver) {
                                 return [
                                     'driver' => $driver->only(['id', 'name', 'license_number']),
                                     'vehicle' => $driver->vehicle ? $driver->vehicle->only(['id', 'registration_number', 'model']) : null,
                                     'amount_paid' => $driver->pivot->amount_paid,
                                     'attended' => $driver->pivot->attended,
                                 ];
                             });

        return response()->json([
            'data' => $attendance,
            'message' => 'Workshop attendance retrieved successfully'
        ]);
    }

    public function payments(Workshop $workshop)
    {
        $payments = $workshop->drivers()
                           ->withPivot('amount_paid')
                           ->get()
                           ->map(function($driver) {
                               return [
                                   'driver' => $driver->only(['id', 'name']),
                                   'amount_paid' => $driver->pivot->amount_paid,
                                   'attended' => $driver->pivot->attended,
                               ];
                           });

        return response()->json([
            'data' => $payments,
            'message' => 'Workshop payments retrieved successfully'
        ]);
    }

    public function upcomingWorkshops()
    {
        $workshops = Workshop::with(['drivers', 'vehicles'])
                           ->upcoming()
                           ->orderBy('date')
                           ->paginate(10);

        return response()->json([
            'data' => $workshops,
            'message' => 'Upcoming workshops retrieved successfully'
        ]);
    }

    public function pastWorkshops()
    {
        $workshops = Workshop::with(['drivers', 'vehicles'])
                           ->past()
                           ->orderBy('date', 'desc')
                           ->paginate(10);

        return response()->json([
            'data' => $workshops,
            'message' => 'Past workshops retrieved successfully'
        ]);
    }
}
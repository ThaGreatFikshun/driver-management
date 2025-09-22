<?php
// app/Http/Controllers/API/LeaveController.php
namespace App\Http\Controllers\API;

use App\Models\Leave;
use App\Models\Driver;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = Leave::with(['driver'])
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);

        return response()->json([
            'data' => $leaves,
            'message' => 'Leaves retrieved successfully'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:drivers,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|in:annual,sick,maternity,paternity,compassionate,other',
            'reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $leave = Leave::create(array_merge(
            $validator->validated(),
            ['status' => 'pending']
        ));

        return response()->json([
            'data' => $leave->load('driver'),
            'message' => 'Leave request submitted successfully'
        ], 201);
    }

    public function show(Leave $leave)
    {
        $leave->load(['driver']);

        return response()->json([
            'data' => $leave,
            'message' => 'Leave retrieved successfully'
        ]);
    }

    public function update(Request $request, Leave $leave)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'type' => 'sometimes|required|in:annual,sick,maternity,paternity,compassionate,other',
            'reason' => 'sometimes|required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $leave->update($validator->validated());

        return response()->json([
            'data' => $leave->fresh(),
            'message' => 'Leave updated successfully'
        ]);
    }

    public function destroy(Leave $leave)
    {
        $leave->delete();

        return response()->json([
            'message' => 'Leave deleted successfully'
        ]);
    }

    public function approve(Leave $leave)
    {
        $leave->update(['status' => 'approved']);

        return response()->json([
            'data' => $leave,
            'message' => 'Leave approved successfully'
        ]);
    }

    public function reject(Leave $leave)
    {
        $leave->update(['status' => 'rejected']);

        return response()->json([
            'data' => $leave,
            'message' => 'Leave rejected successfully'
        ]);
    }

    public function byDriver(Driver $driver)
    {
        $leaves = $driver->leaves()
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);

        return response()->json([
            'data' => $leaves,
            'message' => 'Driver leaves retrieved successfully'
        ]);
    }

    public function byStatus($status)
    {
        $validStatuses = ['pending', 'approved', 'rejected'];
        
        if (!in_array($status, $validStatuses)) {
            return response()->json([
                'message' => 'Invalid status'
            ], 422);
        }

        $leaves = Leave::with(['driver'])
                     ->where('status', $status)
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);

        return response()->json([
            'data' => $leaves,
            'message' => ucfirst($status) . ' leaves retrieved successfully'
        ]);
    }

    public function pendingLeaves()
    {
        $leaves = Leave::with(['driver'])
                     ->pending()
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);

        return response()->json([
            'data' => $leaves,
            'message' => 'Pending leaves retrieved successfully'
        ]);
    }

    public function approvedLeaves()
    {
        $leaves = Leave::with(['driver'])
                     ->approved()
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);

        return response()->json([
            'data' => $leaves,
            'message' => 'Approved leaves retrieved successfully'
        ]);
    }
}
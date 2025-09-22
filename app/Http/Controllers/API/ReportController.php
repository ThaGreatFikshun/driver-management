<?php
// app/Http/Controllers/API/ReportController.php
namespace App\Http\Controllers\API;

use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Workshop;
use App\Models\Leave;
use App\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function attendance(Request $request)
    {
        $query = DB::table('workshop_driver')
                  ->join('drivers', 'workshop_driver.driver_id', '=', 'drivers.id')
                  ->join('workshops', 'workshop_driver.workshop_id', '=', 'workshops.id')
                  ->select(
                      'drivers.name as driver_name',
                      'drivers.license_number',
                      'workshops.title as workshop_title',
                      'workshops.date',
                      'workshop_driver.attended',
                      'workshop_driver.amount_paid'
                  );

        if ($request->has('driver_id')) {
            $query->where('drivers.id', $request->driver_id);
        }

        if ($request->has('workshop_id')) {
            $query->where('workshops.id', $request->workshop_id);
        }

        if ($request->has('date_from')) {
            $query->where('workshops.date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('workshops.date', '<=', $request->date_to);
        }

        $attendance = $query->orderBy('workshops.date', 'desc')
                          ->paginate(15);

        return response()->json([
            'data' => $attendance,
            'message' => 'Attendance report generated successfully'
        ]);
    }

    public function payments(Request $request)
    {
        $query = Payment::with(['driver', 'workshop'])
                      ->completed();

        if ($request->has('driver_id')) {
            $query->where('driver_id', $request->driver_id);
        }

        if ($request->has('workshop_id')) {
            $query->where('workshop_id', $request->workshop_id);
        }

        if ($request->has('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        $payments = $query->orderBy('payment_date', 'desc')
                        ->paginate(15);

        $summary = [
            'total_amount' => $payments->sum('amount'),
            'total_payments' => $payments->total(),
            'average_payment' => $payments->avg('amount'),
        ];

        return response()->json([
            'data' => $payments,
            'summary' => $summary,
            'message' => 'Payments report generated successfully'
        ]);
    }

    public function vehicleUtilization(Request $request)
    {
        $query = Vehicle::withCount(['workshops as total_assignments'])
                      ->withSum('workshops as total_days', 'workshops.days');

        if ($request->has('available')) {
            $query->where('available', $request->available);
        }

        $vehicles = $query->orderBy('total_assignments', 'desc')
                        ->paginate(15);

        return response()->json([
            'data' => $vehicles,
            'message' => 'Vehicle utilization report generated successfully'
        ]);
    }

    public function driverPerformance(Request $request)
    {
        $query = Driver::withCount(['workshops as total_assignments'])
                     ->withCount(['workshops as attended_assignments' => function($query) {
                         $query->where('attended', true);
                     }])
                     ->withSum('workshops as total_earnings', 'workshop_driver.amount_paid');

        if ($request->has('active')) {
            $query->where('active', $request->active);
        }

        $drivers = $query->orderBy('total_earnings', 'desc')
                       ->paginate(15);

        return response()->json([
            'data' => $drivers,
            'message' => 'Driver performance report generated successfully'
        ]);
    }

    public function workshopSummary(Request $request)
    {
        $query = Workshop::withCount('drivers')
                       ->withSum('drivers as total_payments', 'workshop_driver.amount_paid');

        if ($request->has('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $workshops = $query->orderBy('date', 'desc')
                         ->paginate(15);

        return response()->json([
            'data' => $workshops,
            'message' => 'Workshop summary report generated successfully'
        ]);
    }

    public function leaveSummary(Request $request)
    {
        $query = Leave::with('driver')
                    ->select(
                        'driver_id',
                        DB::raw('COUNT(*) as total_leaves'),
                        DB::raw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved_leaves'),
                        DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_leaves'),
                        DB::raw('SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected_leaves')
                    )
                    ->groupBy('driver_id');

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $leaves = $query->orderBy('total_leaves', 'desc')
                      ->paginate(15);

        return response()->json([
            'data' => $leaves,
            'message' => 'Leave summary report generated successfully'
        ]);
    }
}
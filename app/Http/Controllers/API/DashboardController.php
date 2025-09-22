<?php
// app/Http/Controllers/API/DashboardController.php
namespace App\Http\Controllers\API;

use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Workshop;
use App\Models\Leave;
use App\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_drivers' => Driver::count(),
            'active_drivers' => Driver::active()->count(),
            'total_vehicles' => Vehicle::count(),
            'available_vehicles' => Vehicle::available()->count(),
            'total_workshops' => Workshop::count(),
            'upcoming_workshops' => Workshop::upcoming()->count(),
            'pending_leaves' => Leave::pending()->count(),
            'total_payments' => Payment::completed()->sum('amount'),
        ];

        // Upcoming workshops
        $upcomingWorkshops = Workshop::withCount('drivers')
                                   ->upcoming()
                                   ->orderBy('date')
                                   ->take(5)
                                   ->get();

        // Recent leaves
        $recentLeaves = Leave::with('driver')
                           ->pending()
                           ->orderBy('created_at', 'desc')
                           ->take(5)
                           ->get();

        // Driver attendance stats
        $attendanceStats = DB::table('workshop_driver')
                           ->select(
                               DB::raw('COUNT(*) as total_assignments'),
                               DB::raw('SUM(CASE WHEN attended = 1 THEN 1 ELSE 0 END) as attended'),
                               DB::raw('ROUND((SUM(CASE WHEN attended = 1 THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as attendance_rate')
                           )
                           ->first();

        // Monthly payments
        $monthlyPayments = Payment::completed()
                                ->select(
                                    DB::raw('YEAR(payment_date) as year'),
                                    DB::raw('MONTH(payment_date) as month'),
                                    DB::raw('SUM(amount) as total')
                                )
                                ->groupBy('year', 'month')
                                ->orderBy('year', 'desc')
                                ->orderBy('month', 'desc')
                                ->take(6)
                                ->get();

        return response()->json([
            'stats' => $stats,
            'upcoming_workshops' => $upcomingWorkshops,
            'recent_leaves' => $recentLeaves,
            'attendance_stats' => $attendanceStats,
            'monthly_payments' => $monthlyPayments,
            'message' => 'Dashboard data retrieved successfully'
        ]);
    }

    public function driverStats()
    {
        $stats = Driver::select(
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN active = 1 THEN 1 ELSE 0 END) as active'),
            DB::raw('SUM(CASE WHEN active = 0 THEN 1 ELSE 0 END) as inactive')
        )->first();

        $topEarners = Driver::withSum('workshops as total_earnings', 'workshop_driver.amount_paid')
                          ->orderBy('total_earnings', 'desc')
                          ->take(5)
                          ->get();

        return response()->json([
            'stats' => $stats,
            'top_earners' => $topEarners,
            'message' => 'Driver statistics retrieved successfully'
        ]);
    }

    public function workshopStats()
    {
        $stats = Workshop::select(
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN date >= CURDATE() THEN 1 ELSE 0 END) as upcoming'),
            DB::raw('SUM(CASE WHEN date < CURDATE() THEN 1 ELSE 0 END) as completed')
        )->first();

        $recentWorkshops = Workshop::withCount('drivers')
                                 ->orderBy('date', 'desc')
                                 ->take(5)
                                 ->get();

        return response()->json([
            'stats' => $stats,
            'recent_workshops' => $recentWorkshops,
            'message' => 'Workshop statistics retrieved successfully'
        ]);
    }
}
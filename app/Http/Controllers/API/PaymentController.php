<?php
// app/Http/Controllers/API/PaymentController.php
namespace App\Http\Controllers\API;

use App\Models\Payment;
use App\Models\Driver;
use App\Models\Workshop;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['driver', 'workshop'])
                         ->orderBy('payment_date', 'desc')
                         ->paginate(10);

        return response()->json([
            'data' => $payments,
            'message' => 'Payments retrieved successfully'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:drivers,id',
            'workshop_id' => 'required|exists:workshops,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque',
            'reference' => 'nullable|string|max:255',
            'status' => 'required|in:pending,completed,failed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $payment = Payment::create($validator->validated());

        return response()->json([
            'data' => $payment->load(['driver', 'workshop']),
            'message' => 'Payment created successfully'
        ], 201);
    }

    public function show(Payment $payment)
    {
        $payment->load(['driver', 'workshop']);

        return response()->json([
            'data' => $payment,
            'message' => 'Payment retrieved successfully'
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'sometimes|required|numeric|min:0',
            'payment_date' => 'sometimes|required|date',
            'payment_method' => 'sometimes|required|in:cash,bank_transfer,mobile_money,cheque',
            'reference' => 'nullable|string|max:255',
            'status' => 'sometimes|required|in:pending,completed,failed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $payment->update($validator->validated());

        return response()->json([
            'data' => $payment->fresh(),
            'message' => 'Payment updated successfully'
        ]);
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return response()->json([
            'message' => 'Payment deleted successfully'
        ]);
    }

    public function complete(Payment $payment)
    {
        $payment->update([
            'status' => 'completed',
            'payment_date' => now()
        ]);

        return response()->json([
            'data' => $payment,
            'message' => 'Payment marked as completed'
        ]);
    }

    public function cancel(Payment $payment)
    {
        $payment->update(['status' => 'failed']);

        return response()->json([
            'data' => $payment,
            'message' => 'Payment cancelled'
        ]);
    }

    public function byDriver(Driver $driver)
    {
        $payments = $driver->payments()
                         ->with(['workshop'])
                         ->orderBy('payment_date', 'desc')
                         ->paginate(10);

        return response()->json([
            'data' => $payments,
            'message' => 'Driver payments retrieved successfully'
        ]);
    }

    public function byWorkshop(Workshop $workshop)
    {
        $payments = $workshop->payments()
                           ->with(['driver'])
                           ->orderBy('payment_date', 'desc')
                           ->paginate(10);

        return response()->json([
            'data' => $payments,
            'message' => 'Workshop payments retrieved successfully'
        ]);
    }

    public function byStatus($status)
    {
        $validStatuses = ['pending', 'completed', 'failed'];
        
        if (!in_array($status, $validStatuses)) {
            return response()->json([
                'message' => 'Invalid status'
            ], 422);
        }

        $payments = Payment::with(['driver', 'workshop'])
                         ->where('status', $status)
                         ->orderBy('payment_date', 'desc')
                         ->paginate(10);

        return response()->json([
            'data' => $payments,
            'message' => ucfirst($status) . ' payments retrieved successfully'
        ]);
    }

    public function totalPayments()
    {
        $total = Payment::completed()->sum('amount');

        return response()->json([
            'data' => ['total_amount' => $total],
            'message' => 'Total payments calculated successfully'
        ]);
    }
}
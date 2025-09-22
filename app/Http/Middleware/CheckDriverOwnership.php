<?php
// app/Http/Middleware/CheckDriverOwnership.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Driver;

class CheckDriverOwnership
{
    public function handle(Request $request, Closure $next)
    {
        $driverId = $request->route('driver') ?? $request->route('id');
        
        $driver = Driver::findOrFail($driverId);
        
        // For now, allow all authenticated users to access drivers
        // You can add ownership logic later if needed
        // if ($request->user()->id !== $driver->user_id) {
        //     return response()->json(['message' => 'Unauthorized'], 403);
        // }

        return $next($request);
    }
}
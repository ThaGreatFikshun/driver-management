<?php
// app/Http/Middleware/CheckWorkshopAccess.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Workshop;

class CheckWorkshopAccess
{
    public function handle(Request $request, Closure $next)
    {
        $workshopId = $request->route('workshop') ?? $request->route('id');
        
        $workshop = Workshop::findOrFail($workshopId);
        
        // Add access control logic here if needed
        // For example, only allow users who are assigned to this workshop
        
        return $next($request);
    }
}
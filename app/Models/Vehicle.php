<?php
// app/Models/Vehicle.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = ['registration_number', 'model', 'capacity', 'available'];

    /**
     * The workshops that the vehicle is assigned to.
     */
    public function workshops(): BelongsToMany
    {
        return $this->belongsToMany(Workshop::class, 'workshop_driver', 'vehicle_id', 'workshop_id')
                    ->withPivot('driver_id', 'amount_paid', 'attended')
                    ->withTimestamps();
    }

    /**
     * The drivers that used this vehicle.
     */
    public function drivers(): BelongsToMany
    {
        return $this->belongsToMany(Driver::class, 'workshop_driver', 'vehicle_id', 'driver_id')
                    ->withPivot('workshop_id', 'amount_paid', 'attended')
                    ->withTimestamps();
    }

    /**
     * Scope a query to only include available vehicles.
     */
    public function scopeAvailable($query)
    {
        return $query->where('available', true);
    }

    /**
     * Check if vehicle is currently assigned to any workshop.
     */
    public function getIsAssignedAttribute()
    {
        return $this->workshops()->whereHas('workshop', function ($query) {
            $query->where('date', '>=', now());
        })->exists();
    }

    /**
     * Get the utilization rate of the vehicle.
     */
    public function getUtilizationRateAttribute()
    {
        $totalAssignments = $this->workshops->count();
        // You can customize this based on your business logic
        return min($totalAssignments * 10, 100); // Example calculation
    }
}
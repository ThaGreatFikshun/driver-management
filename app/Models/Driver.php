<?php
// app/Models/Driver.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'contact_info', 'license_number', 'active', 'user_id'];

    /**
     * The user that owns the driver.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The workshops that belong to the driver.
     */
    public function workshops(): BelongsToMany
    {
        return $this->belongsToMany(Workshop::class, 'workshop_driver')
                    ->using(WorkshopDriver::class)  // Specify the pivot model here
                    ->withPivot('vehicle_id', 'amount_paid', 'attended')  // Pivot columns
                    ->withTimestamps();
    }

    /**
     * The vehicles assigned to the driver through workshops.
     */
    public function vehicles(): BelongsToMany
    {
        return $this->belongsToMany(Vehicle::class, 'workshop_driver', 'driver_id', 'vehicle_id')
                    ->withPivot('workshop_id', 'amount_paid', 'attended')
                    ->withTimestamps();
    }

    /**
     * Get the leave requests for the driver.
     */
    public function leaves(): HasMany
    {
        return $this->hasMany(Leave::class);
    }

    /**
     * Get the payments for the driver.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Scope a query to only include active drivers.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Get the total amount earned by the driver (optimized for large datasets).
     * This will automatically fetch the total earnings from the `workshops` relationship.
     */
    public function getTotalEarningsAttribute()
    {
        return $this->workshops()
                    ->wherePivot('amount_paid', '>', 0)  // Only include paid workshops
                    ->sum('workshop_driver.amount_paid');  // Reference the actual pivot table column directly
    }


    /**
     * Get the attendance rate of the driver (optimized for large datasets).
     * This calculates the percentage of workshops attended by the driver.
     */
    public function getAttendanceRateAttribute()
    {
        $totalWorkshops = $this->workshops()->count();
        if ($totalWorkshops === 0) {
            return 0;
        }

        $attendedWorkshops = $this->workshops()->wherePivot('attended', true)->count();
        return ($attendedWorkshops / $totalWorkshops) * 100;
    }

    /**
     * Helper method to fetch the amount paid for a specific workshop.
     * This is useful if you need the exact amount for a workshop in the UI or calculations.
     */
    public function getAmountPaidForWorkshop($workshopId)
    {
        return $this->workshops()->wherePivot('workshop_id', $workshopId)->first()->pivot->amount_paid ?? 0;
    }
}

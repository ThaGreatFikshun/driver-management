<?php
// app/Models/Workshop.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'date', 'location', 'days', 'budget', 'description'];

    protected $casts = [
        'date' => 'date',
        'budget' => 'decimal:2',
    ];

    /**
     * The drivers that belong to the workshop.
     */
    public function drivers(): BelongsToMany
    {
        return $this->belongsToMany(Driver::class, 'workshop_driver')
                    ->using(WorkshopDriver::class)
                    ->withPivot('vehicle_id', 'amount_paid', 'attended')
                    ->withTimestamps();
    }

    /**
     * The vehicles assigned to this workshop.
     */
    public function vehicles(): BelongsToMany
    {
        return $this->belongsToMany(Vehicle::class, 'workshop_driver', 'workshop_id', 'vehicle_id')
                    ->withPivot('driver_id', 'amount_paid', 'attended')
                    ->withTimestamps();
    }

    /**
     * Get the payments for the workshop.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Scope a query to only include upcoming workshops.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now());
    }

    /**
     * Scope a query to only include past workshops.
     */
    public function scopePast($query)
    {
        return $query->where('date', '<', now());
    }

    /**
     * Get the total amount paid to drivers for this workshop.
     */
    public function getTotalPaidAttribute()
    {
        return $this->drivers->sum('pivot.amount_paid');
    }

    /**
     * Get the attendance count for this workshop.
     */
    public function getAttendanceCountAttribute()
    {
        return $this->drivers->where('pivot.attended', true)->count();
    }

    /**
     * Get the attendance percentage for this workshop.
     */
    public function getAttendancePercentageAttribute()
    {
        $totalDrivers = $this->drivers->count();
        if ($totalDrivers === 0) {
            return 0;
        }

        return ($this->attendance_count / $totalDrivers) * 100;
    }
}
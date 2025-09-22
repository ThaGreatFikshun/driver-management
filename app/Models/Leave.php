<?php
// app/Models/Leave.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = ['driver_id', 'start_date', 'end_date', 'type', 'status', 'reason'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the driver that owns the leave request.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Scope a query to only include pending leave requests.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include approved leave requests.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include rejected leave requests.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Get the duration of the leave in days.
     */
    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Check if the leave is currently active.
     */
    public function getIsActiveAttribute()
    {
        $now = now();
        return $this->status === 'approved' && 
               $this->start_date <= $now && 
               $this->end_date >= $now;
    }

    /**
     * Check if the leave is in the future.
     */
    public function getIsUpcomingAttribute()
    {
        return $this->status === 'approved' && $this->start_date > now();
    }
}
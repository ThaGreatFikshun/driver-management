<?php
// app/Models/WorkshopDriver.php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class WorkshopDriver extends Pivot
{
    protected $table = 'workshop_driver';

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'attended' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the driver associated with the pivot.
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the workshop associated with the pivot.
     */
    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }

    /**
     * Get the vehicle associated with the pivot.
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
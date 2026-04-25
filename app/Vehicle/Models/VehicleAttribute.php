<?php

namespace App\Vehicle\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleAttribute extends Model
{
    protected $table = 'vehicle_attributes';

    protected $fillable = [
        'vehicle_id',
        'key',
        'value',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
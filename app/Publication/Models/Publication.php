<?php

namespace App\Publication\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    protected $fillable = [
        'vehicle_id',
        'integration_id',
        'external_id',
        'status',
        'error_message',
        'error_code',
        'retry_count',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(\App\Vehicle\Models\Vehicle::class);
    }

    public function integration(): BelongsTo
    {
        return $this->belongsTo(\App\Integration\Models\Integration::class);
    }
}
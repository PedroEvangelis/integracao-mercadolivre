<?php

namespace App\Vehicle\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $attributes = [
        'status' => 'pending',
    ];

    protected $fillable = [
        'company_id',
        'external_id',
        'title',
        'description',
        'price',
        'currency',
        'type',
        'zipcode',
        'phone',
        'phone_hidden',
        'images',
        'video_url',
        'status',
        'brand',
        'model',
        'year',
        'color',
        'fuel_type',
        'transmission',
        'mileage',
        'doors',
    ];

    protected $casts = [
        'images' => 'array',
        'year' => 'integer',
        'mileage' => 'integer',
        'doors' => 'integer',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(\App\Company\Models\Company::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(\App\Publication\Models\Publication::class);
    }

    public function vehicleAttributes(): HasMany
    {
        return $this->hasMany(VehicleAttribute::class);
    }
}
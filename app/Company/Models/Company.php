<?php

namespace App\Company\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class Company extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'third_party_token',
        'is_active',
        'is_admin',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_admin' => 'boolean',
    ];

    protected $hidden = [
        'password',
        'third_party_token',
    ];

    public function setPasswordAttribute($value): void
    {
        $this->attributes['password'] = $value ? Hash::make($value) : null;
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    public function integrations(): HasMany
    {
        return $this->hasMany(\App\Integration\Models\Integration::class);
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(\App\Vehicle\Models\Vehicle::class);
    }

    public function generateThirdPartyToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->update(['third_party_token' => $token]);
        return $token;
    }

    public function invalidateThirdPartyToken(): void
    {
        $this->update(['third_party_token' => null]);
    }
}
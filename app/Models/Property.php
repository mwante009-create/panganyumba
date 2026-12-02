<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'listed_by_id',
        'title',
        'description',
        'location',
        'latitude',
        'longitude',
        'price',
        'property_type',
        'bedrooms',
        'bathrooms',
        'size_sqm',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'size_sqm' => 'integer',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    /*
    |--------------------------------------------------------------------------
    | Owner
    |--------------------------------------------------------------------------
    */

    public function owner(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'owner_id'
        );
    }

    public function listedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'listed_by_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Images
    |--------------------------------------------------------------------------
    */

    public function images(): HasMany
    {
        return $this->hasMany(
            PropertyImage::class,
            'property_id'
        );
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(
            PropertyImage::class,
            'property_id'
        )->where(
            'is_primary',
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Rental Applications
    |--------------------------------------------------------------------------
    */

    public function rentalApplications(): HasMany
    {
        return $this->hasMany(
            RentalApplication::class,
            'property_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Leases
    |--------------------------------------------------------------------------
    */

    public function leases(): HasMany
    {
        return $this->hasMany(
            Lease::class,
            'property_id'
        );
    }

    public function activeLease(): HasOne
    {
        return $this->hasOne(
            Lease::class,
            'property_id'
        )->where(
            'status',
            'active'
        );
    }
}

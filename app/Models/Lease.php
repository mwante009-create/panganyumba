<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lease extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'property_id',
        'tenant_id',
        'lease_number',
        'start_date',
        'end_date',
        'monthly_rent',
        'security_deposit',
        'terms',
        'status',
        'terminated_at',
        'termination_reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'monthly_rent' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'terminated_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(RentalApplication::class, 'application_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'lease_id');
    }

    public function rentInvoices(): HasMany
    {
        return $this->hasMany(RentInvoice::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    public function isTerminated(): bool
    {
        return $this->status === 'terminated';
    }

    public function refreshStatus(): void
    {
        if (
            $this->status === 'active' &&
            $this->end_date &&
            $this->end_date->lt(today())
        ) {
            $this->update(['status' => 'expired']);
        }
    }
}

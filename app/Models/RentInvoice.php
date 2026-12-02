<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'tenant_id',
        'invoice_number',
        'billing_month',
        'contract_months',
        'contract_start_date',
        'issue_date',
        'due_date',
        'rent_amount',
        'late_fee',
        'total_amount',
        'paid_amount',
        'status',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'contract_start_date' => 'date',
        'rent_amount' => 'decimal:2',
        'late_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            Payment::class,
            'rent_invoice_id'
        );
    }

    public function getBalanceAttribute(): float
    {
        return max(
            0,
            (float) $this->total_amount
            - (float) $this->paid_amount
        );
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'paid'
            && $this->status !== 'cancelled'
            && $this->due_date !== null
            && $this->due_date->lt(today());
    }

    public function updatePaymentStatus(): void
    {
        if ($this->status === 'cancelled') {
            return;
        }

        $paidAmount = (float) $this->payments()
            ->where('status', 'paid')
            ->sum('amount');

        $this->paid_amount = $paidAmount;

        $total = (float) $this->total_amount;

        if ($paidAmount >= $total) {
            $this->status = 'paid';
            $this->paid_at ??= now();
        } elseif ($paidAmount > 0) {
            $this->status = 'partially_paid';
            $this->paid_at = null;
        } elseif ($this->due_date !== null && $this->due_date->lt(today())) {
            $this->status = 'overdue';
            $this->paid_at = null;
        } else {
            $this->status = 'unpaid';
            $this->paid_at = null;
        }

        $this->save();
    }
}

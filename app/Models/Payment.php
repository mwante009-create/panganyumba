<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'rent_invoice_id',
        'lease_id',
        'tenant_id',
        'amount',
        'payment_for',
        'payment_method',
        'network_provider',
        'payer_phone',
        'transaction_reference',
        'gateway_transaction_id',
        'gateway_reference',
        'receipt_number',
        'payment_date',
        'due_date',
        'billing_month',
        'status',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'due_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public function rentInvoice(): BelongsTo
    {
        return $this->belongsTo(
            RentInvoice::class,
            'rent_invoice_id'
        );
    }

    public function lease(): BelongsTo
    {
        return $this->belongsTo(
            Lease::class
        );
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'tenant_id'
        );
    }
}

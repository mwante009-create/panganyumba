<?php

namespace App\Observers;

use App\Models\Payment;
use App\Models\User;
use App\Services\NotificationService;

class PaymentObserver
{
    public function created(Payment $payment): void
    {
        $this->notifyRecipients($payment, 'created');
    }

    public function updated(Payment $payment): void
    {
        if (! $payment->wasChanged('status')) {
            return;
        }

        $this->notifyRecipients($payment, 'updated');
    }

    private function notifyRecipients(Payment $payment, string $event): void
    {
        $payment->loadMissing([
            'tenant',
            'lease.property.owner',
        ]);

        $recipients = collect();

        if ($payment->tenant) {
            $recipients->push($payment->tenant);
        }

        if ($payment->lease?->property?->owner) {
            $recipients->push($payment->lease->property->owner);
        }

        $managers = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['admin', 'property_manager']);
        })->get();

        $recipients = $recipients
            ->merge($managers)
            ->unique('id');

        $service = app(NotificationService::class);

        foreach ($recipients as $user) {
            $service->send(
                $user,
                'payment',
                $event === 'created' ? 'Malipo mapya' : 'Hali ya malipo imebadilishwa',
                'Malipo ya '
                    . number_format((float) $payment->amount, 2)
                    . ' yana hali ya '
                    . match ($payment->status) {
                        'paid' => 'kulipwa',
                        'pending' => 'kusubiri',
                        'failed' => 'kushindikana',
                        'reversed' => 'kurejeshwa',
                        default => $payment->status,
                    }
                    . '.',
                $payment
            );
        }
    }
}

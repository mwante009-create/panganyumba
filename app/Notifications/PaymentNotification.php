<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PaymentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Payment $payment,
        public string $event = 'created'
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $payment = $this->payment->loadMissing([
            'lease',
            'tenant',
        ]);

        return [
            'title' => 'Payment ' . ucfirst($this->event),
            'message' => 'Payment of '
                . number_format((float) $payment->amount, 2)
                . ' has been '
                . $payment->status
                . '.',
            'type' => 'payment',
            'payment_id' => $payment->id,
            'status' => $payment->status,
            'amount' => $payment->amount,
            'url' => url('/payments/' . $payment->id),
        ];
    }
}
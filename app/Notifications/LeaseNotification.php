<?php

namespace App\Notifications;

use App\Models\Lease;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class LeaseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Lease $lease,
        public string $event = 'created'
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $lease = $this->lease->loadMissing([
            'property',
            'tenant',
        ]);

        if ($this->event === 'terminated') {

            return [
                'title' => 'Lease Terminated',
                'message' => 'Lease '
                    . $lease->lease_number
                    . ' has been terminated.',
                'type' => 'lease_terminated',
                'lease_id' => $lease->id,
                'url' => url('/leases/' . $lease->id),
            ];
        }

        return [
            'title' => 'New Lease Created',
            'message' => 'A new lease '
                . $lease->lease_number
                . ' has been created.',
            'type' => 'lease_created',
            'lease_id' => $lease->id,
            'url' => url('/leases/' . $lease->id),
        ];
    }
}
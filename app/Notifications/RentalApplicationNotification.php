<?php

namespace App\Notifications;

use App\Models\RentalApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class RentalApplicationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public RentalApplication $application,
        public string $event = 'created'
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $application = $this->application->loadMissing([
            'property',
            'tenant',
        ]);

        if ($this->event === 'created') {

            return [
                'title' => 'New Rental Application',
                'message' => 'A new rental application has been submitted for '
                    . ($application->property?->title ?? 'a property')
                    . '.',
                'type' => 'rental_application',
                'application_id' => $application->id,
                'url' => route('applications.show', $application),
            ];
        }

        return [
            'title' => 'Rental Application Updated',
            'message' => 'Your rental application for '
                . ($application->property?->title ?? 'a property')
                . ' is now '
                . ucfirst($application->status)
                . '.',
            'type' => 'rental_application_status',
            'application_id' => $application->id,
            'status' => $application->status,
            'url' => route('applications.show', $application),
        ];
    }
}
<?php

namespace App\Observers;

use App\Models\RentalApplication;
use App\Models\User;
use App\Services\NotificationService;

class RentalApplicationObserver
{
    public function created(RentalApplication $application): void
    {
        $application->loadMissing([
            'property.owner',
            'tenant',
        ]);

        $recipients = collect();

        if ($application->property?->owner) {
            $recipients->push($application->property->owner);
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
                'rental_application',
                'Ombi jipya la upangaji',
                'Ombi jipya la upangaji limetumwa kwa '
                    . ($application->property?->title ?? 'tangazo la nyumba')
                    . '.',
                $application
            );
        }
    }

    public function updated(RentalApplication $application): void
    {
        if (! $application->wasChanged('status')) {
            return;
        }

        $application->loadMissing([
            'property',
            'tenant',
        ]);

        if (! $application->tenant) {
            return;
        }

        app(NotificationService::class)->send(
            $application->tenant,
            'rental_application_status',
            'Ombi la upangaji limebadilishwa',
            'Ombi lako la upangaji kwa '
                . ($application->property?->title ?? 'tangazo la nyumba')
                . ' sasa lina hali ya '
                . match ($application->status) {
                    'approved' => 'kukubaliwa',
                    'rejected' => 'kukataliwa',
                    'cancelled' => 'kufutwa',
                    default => $application->status,
                }
                . '.',
            $application
        );
    }
}

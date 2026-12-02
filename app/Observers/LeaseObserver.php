<?php

namespace App\Observers;

use App\Models\Lease;
use App\Services\NotificationService;

class LeaseObserver
{
    public function created(Lease $lease): void
    {
        $lease->loadMissing([
            'tenant',
            'property',
        ]);

        if (! $lease->tenant) {
            return;
        }

        app(NotificationService::class)->send(
            $lease->tenant,
            'lease_created',
            'Mkataba mpya umeundwa',
            'Mkataba namba '
                . $lease->lease_number
                . ' umeundwa.',
            $lease
        );
    }

    public function updated(Lease $lease): void
    {
        if (! $lease->wasChanged('status')) {
            return;
        }

        $lease->loadMissing(['tenant', 'property']);

        if (
            $lease->status === 'terminated'
            && $lease->tenant
        ) {
            app(NotificationService::class)->send(
                $lease->tenant,
                'lease_terminated',
                'Mkataba umesitishwa',
                'Mkataba namba ' . $lease->lease_number . ' umesitishwa.',
                $lease
            );
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Services\SmsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Expire active leases whose end_date has passed and notify soon-to-expire tenants.
 *
 * Runs daily at 00:10 Africa/Dar_es_Salaam via routes/console.php.
 */
class ExpireLeases extends Command
{
    protected $signature = 'leases:expire
                            {--dry-run : Show what would be done without making changes}
                            {--notify-days=7 : Days ahead to send expiry warning SMS}';

    protected $description = 'Expire active leases past their end_date and send upcoming-expiry SMS warnings';

    public function handle(SmsService $sms): int
    {
        $dryRun      = (bool) $this->option('dry-run');
        $notifyDays  = (int)  $this->option('notify-days');

        if ($dryRun) {
            $this->warn('🔍 DRY-RUN mode — no changes will be made.');
        }

        // ── 1. Expire leases whose end_date is in the past ──────────────────
        $expiredQuery = Lease::where('status', 'active')
            ->whereDate('end_date', '<', now()->toDateString())
            ->with(['tenant', 'property']);

        $count = 0;

        foreach ($expiredQuery->get() as $lease) {
            $this->line("  Expiring lease {$lease->lease_number} (end: {$lease->end_date})");

            if (! $dryRun) {
                $lease->update(['status' => 'expired']);

                // Notify tenant via SMS
                try {
                    if ($lease->tenant?->phone) {
                        $propertyTitle = $lease->property?->title ?? 'mali yako';
                        $sms->send(
                            $lease->tenant->phone,
                            "PangaNyumba: Mkataba wako ({$lease->lease_number}) wa \"{$propertyTitle}\" " .
                            "umemalizika tarehe {$lease->end_date->format('d/m/Y')}. " .
                            "Wasiliana na mmiliki au tafuta mali mpya: wa.me/255763495509"
                        );
                    }
                } catch (\Throwable $e) {
                    Log::warning("ExpireLeases: SMS failed for lease #{$lease->id}: {$e->getMessage()}");
                }
            }

            $count++;
        }

        $this->info("✅ {$count} lease(s) marked as expired.");

        // ── 2. Send upcoming-expiry warnings (N days ahead) ─────────────────
        if ($notifyDays > 0) {
            $warnDate = now()->addDays($notifyDays)->toDateString();

            $upcomingQuery = Lease::where('status', 'active')
                ->whereDate('end_date', '=', $warnDate)
                ->with(['tenant', 'property']);

            $warnCount = 0;

            foreach ($upcomingQuery->get() as $lease) {
                $this->line("  Warning lease {$lease->lease_number} expires in {$notifyDays} days");

                if (! $dryRun) {
                    try {
                        if ($lease->tenant?->phone) {
                            $propertyTitle = $lease->property?->title ?? 'mali yako';
                            $sms->send(
                                $lease->tenant->phone,
                                "PangaNyumba: Kumbusho — mkataba wako ({$lease->lease_number}) wa \"{$propertyTitle}\" " .
                                "utamalizika baada ya siku {$notifyDays} tarehe {$lease->end_date->format('d/m/Y')}. " .
                                "Wasiliana na mmiliki kwa muda: wa.me/255763495509"
                            );
                        }
                    } catch (\Throwable $e) {
                        Log::warning("ExpireLeases: Warning SMS failed for lease #{$lease->id}: {$e->getMessage()}");
                    }
                }

                $warnCount++;
            }

            $this->info("📱 {$warnCount} expiry warning(s) sent ({$notifyDays}-day notice).");
        }

        return self::SUCCESS;
    }
}

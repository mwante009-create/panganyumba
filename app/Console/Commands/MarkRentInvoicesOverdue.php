<?php

namespace App\Console\Commands;

use App\Models\RentInvoice;
use Illuminate\Console\Command;
class MarkRentInvoicesOverdue extends Command
{
    protected $signature = 'rent:mark-overdue';

    protected $description =
        'Mark unpaid rent invoices as overdue after their due date';

    public function handle(): int
    {
        $invoices = RentInvoice::whereNotIn(
            'status',
            ['paid', 'cancelled']
        )
        ->whereDate(
            'due_date',
            '<',
            now()->toDateString()
        )
        ->get();

        $count = 0;

        foreach ($invoices as $invoice) {

            $invoice->updatePaymentStatus();

            if ($invoice->status === 'overdue') {
                $count++;
            }
        }

        $this->info(
            $count . ' rent invoice(s) marked as overdue.'
        );

        return self::SUCCESS;
    }
}
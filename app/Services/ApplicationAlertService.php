<?php

namespace App\Services;

use App\Models\RentalApplication;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * ApplicationAlertService
 *
 * Sends in-app notifications, emails, and SMS messages for key
 * events in the rental application lifecycle.
 *
 * SMS messages are concise (≤160 chars where possible) and written
 * in plain Swahili so they are readable on any handset.
 */
class ApplicationAlertService
{
    public function __construct(
        private readonly NotificationService $notifications,
        private readonly SmsService $sms,
    ) {}

    // ─────────────────────────────────────────────────────────────
    //  Application submitted
    // ─────────────────────────────────────────────────────────────

    /**
     * Fires immediately after a tenant submits a new application.
     *
     * Recipients:
     *  1. Tenant  — "your application has been received"
     *  2. Owner   — "a new application has arrived"
     */
    public function applicationReceived(RentalApplication $application, User $owner): void
    {
        $propertyTitle = $application->property->title ?? 'Nyumba';
        $tenantName    = $application->tenant->name ?? 'Mpangaji';
        $appId         = $application->id;

        // ── Notify & SMS tenant ──────────────────────────────────
        $this->deliver(
            user:         $application->tenant,
            type:         'application_received',
            title:        'Ombi lako limepokelewa ✓',
            notification: "Ombi lako la kupanga \"{$propertyTitle}\" (#{$appId}) limewasilishwa. " .
                          "Utajulishwa kwa SMS ukipata jibu.",
            sms:          "PangaNyumba: Ombi lako la \"{$propertyTitle}\" (#{$appId}) limepokelewa kikamilifu. " .
                          "Subiri jibu la mmiliki. Maswali: wa.me/255763495509",
            related:      $application,
        );

        // ── Notify & SMS owner ───────────────────────────────────
        $this->deliver(
            user:         $owner,
            type:         'application_received',
            title:        "Ombi jipya la kupanga nyumba yako",
            notification: "{$tenantName} ametuma ombi la kupanga \"{$propertyTitle}\" (#{$appId}). " .
                          "Ingia kwenye PangaNyumba ili uliangalie.",
            sms:          "PangaNyumba: {$tenantName} ameomba nyumba yako \"{$propertyTitle}\" (#{$appId}). " .
                          "Ingia PangaNyumba kulipitia.",
            related:      $application,
        );
    }

    // ─────────────────────────────────────────────────────────────
    //  Application reviewed (approved or rejected)
    // ─────────────────────────────────────────────────────────────

    /**
     * Fires after an owner approves or rejects an application.
     *
     * Recipient: Tenant only (owner already knows the outcome).
     */
    public function applicationReviewed(RentalApplication $application): void
    {
        $propertyTitle = $application->property->title ?? 'Nyumba';
        $appId         = $application->id;
        $accepted      = $application->status === 'approved';

        if ($accepted) {
            $notificationMsg = "🎉 Hongera! Ombi lako la kupanga \"{$propertyTitle}\" (#{$appId}) LIMEKUBALIWA. " .
                               "Ingia PangaNyumba kuona hatua inayofuata — mkataba wa upangaji.";

            $smsMsg = "PangaNyumba: HONGERA! Ombi lako la \"{$propertyTitle}\" (#{$appId}) LIMEKUBALIWA. " .
                      "Ingia mfumoni kuanza mkataba. Maswali: wa.me/255763495509";
        } else {
            $notificationMsg = "Samahani, ombi lako la \"{$propertyTitle}\" (#{$appId}) HALIKUKUBALIWA wakati huu." .
                               ($application->review_notes ? " Ujumbe wa mmiliki: \"{$application->review_notes}\"." : '') .
                               " Unaweza kutafuta nyumba nyingine kwenye PangaNyumba.";

            $smsMsg = "PangaNyumba: Ombi lako la \"{$propertyTitle}\" (#{$appId}) halikukubaliwa. " .
                      "Tafuta nyumba nyingine kwenye PangaNyumba au wa.me/255763495509.";
        }

        $this->deliver(
            user:         $application->tenant,
            type:         'application_' . $application->status,
            title:        $accepted ? '🎉 Ombi lako limekubaliwa!' : 'Jibu la ombi lako',
            notification: $notificationMsg,
            sms:          $smsMsg,
            related:      $application,
        );
    }

    // ─────────────────────────────────────────────────────────────
    //  Payment confirmation SMS
    // ─────────────────────────────────────────────────────────────

    /**
     * Sends a payment-confirmation SMS to the tenant after their
     * payment has been marked as paid by the system/admin.
     */
    public function paymentConfirmed(\App\Models\Payment $payment): void
    {
        $tenant = $payment->tenant;
        if (! $tenant) {
            return;
        }

        $propertyTitle = $payment->lease?->property?->title ?? 'Nyumba';
        $amount        = number_format((float) $payment->amount, 0, '.', ',');
        $receipt       = $payment->receipt_number ?? "#{$payment->id}";
        $month         = $payment->billing_month
            ? \Carbon\Carbon::parse($payment->billing_month . '-01')->translatedFormat('F Y')
            : now()->translatedFormat('F Y');

        $message = "Malipo ya TZS {$amount} kwa \"{$propertyTitle}\" ({$month}) yamethibitishwa. Risiti namba: {$receipt}.";
        $sms = "PangaNyumba: Malipo yako ya TZS {$amount} kwa \"{$propertyTitle}\" ({$month}) yamethibitishwa. Risiti: {$receipt}. Ahsante!";

        if ($payment->rentInvoice?->contract_months) {
            if ($payment->rentInvoice->status === 'paid') {
                $message .= ' Mkataba wa miezi '.$payment->rentInvoice->contract_months.' sasa uko tayari. Fungua malipo haya na uchague “Endelea na Mkataba”.';
                $sms .= ' Ankara ya mkataba imelipwa yote; ingia kwenye malipo haya uchague “Endelea na Mkataba”.';
            } else {
                $balance = number_format((float) $payment->rentInvoice->balance, 0, '.', ',');
                $message .= ' Salio la TZS '.$balance.' bado linahitajika kabla mkataba haujafunguka.';
            }
        }

        $this->deliver(
            user:         $tenant,
            type:         'payment_confirmed',
            title:        'Malipo yako yamethibitishwa ✓',
            notification: $message,
            sms:          $sms,
            related:      $payment,
            smsTo:        $payment->payer_phone,
        );
    }

    // ─────────────────────────────────────────────────────────────
    //  Lease created
    // ─────────────────────────────────────────────────────────────

    /**
     * Fires after a new lease is created. Notifies the tenant.
     */
    public function leaseCreated(\App\Models\Lease $lease): void
    {
        $tenant = $lease->tenant;
        if (! $tenant) {
            return;
        }

        $propertyTitle = $lease->property->title ?? 'Nyumba';
        $leaseNum      = $lease->lease_number;
        $endDate       = $lease->end_date?->format('d/m/Y') ?? '—';

        $this->deliver(
            user:         $tenant,
            type:         'lease_created',
            title:        'Mkataba wako umeundwa ✓',
            notification: "Mkataba wako wa upangaji wa \"{$propertyTitle}\" ({$leaseNum}) umeundwa. " .
                          "Ingia PangaNyumba kuuona na kuupakua.",
            sms:          "PangaNyumba: Mkataba wako wa \"{$propertyTitle}\" ({$leaseNum}) umeundwa. " .
                          "Muda: hadi {$endDate}. Ingia mfumoni kuuona.",
            related:      $lease,
        );
    }

    // ─────────────────────────────────────────────────────────────
    //  Internal delivery helper
    // ─────────────────────────────────────────────────────────────

    /**
     * Creates an in-app notification, sends an email, and sends SMS
     * (if the user has a phone number). Errors are logged but never
     * propagated — a failed notification must never break the core flow.
     */
    private function deliver(
        User   $user,
        string $type,
        string $title,
        string $notification,
        string $sms,
        ?object $related = null,
        ?string $smsTo = null,
    ): void {
        // 1. In-app notification (always)
        try {
            $this->notifications->send($user, $type, $title, $notification, $related instanceof \Illuminate\Database\Eloquent\Model ? $related : null);
        } catch (\Throwable $e) {
            Log::warning("In-app notification failed [{$type}] for user #{$user->id}: {$e->getMessage()}");
        }

        // 2. Email (best-effort)
        try {
            Mail::raw($notification, function ($mail) use ($user, $title) {
                $mail->to($user->email)->subject($title . ' | PangaNyumba');
            });
        } catch (\Throwable $e) {
            Log::warning("Email notification failed [{$type}] for user #{$user->id}: {$e->getMessage()}");
        }

        // 3. SMS (only if phone number is registered)
        $smsRecipient = $smsTo ?: $user->phone;
        if ($smsRecipient) {
            try {
                $this->sms->send($smsRecipient, $sms);
            } catch (\Throwable $e) {
                Log::warning("SMS failed [{$type}] for user #{$user->id} ({$smsRecipient}): {$e->getMessage()}");
            }
        }
    }
}

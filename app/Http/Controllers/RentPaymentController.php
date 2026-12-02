<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\RentInvoice;
use App\Services\ApplicationAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RentPaymentController extends Controller
{
    public function create(
        Request $request,
        RentInvoice $rentInvoice
    ) {
        $this->authorizeInvoice(
            $request,
            $rentInvoice
        );

        if ($rentInvoice->status === 'cancelled') {
            return redirect()->route('rent-invoices.show', $rentInvoice)
                ->with('warning', 'Ankara hii imefutwa na haiwezi kupokea malipo. Rudi kwenye ukurasa wa mkataba ili uombe ankara mpya.');
        }

        $rentInvoice->updatePaymentStatus();
        $rentInvoice->refresh();

        if ($rentInvoice->status === 'paid') {
            return redirect()->route('rent-invoices.show', $rentInvoice)
                ->with('info', 'Ankara hii imelipwa kikamilifu. Hakuna malipo mengine yanayohitajika.');
        }

        $pendingAmount = (float) $rentInvoice->payments()
            ->where('status', 'pending')
            ->sum('amount');
        $availableBalance = max(0, (float) $rentInvoice->total_amount
            - (float) $rentInvoice->paid_amount - $pendingAmount);

        if ($availableBalance <= 0) {
            return redirect()->route('rent-invoices.show', $rentInvoice)
                ->with('info', 'Ombi lako la malipo ya TZS '.number_format($pendingAmount, 0, '.', ',').' linasubiri kuthibitishwa. Subiri ujumbe wa uthibitisho kabla ya kutuma malipo mengine.');
        }

        return view(
            'rent-payments.create',
            compact('rentInvoice', 'pendingAmount', 'availableBalance')
        );
    }

    public function store(
        Request $request,
        RentInvoice $rentInvoice
    ) {
        $this->authorizeInvoice(
            $request,
            $rentInvoice
        );

        if ($rentInvoice->status === 'cancelled') {
            return redirect()->route('rent-invoices.show', $rentInvoice)
                ->with('warning', 'Ankara hii imefutwa na haiwezi kupokea malipo.');
        }

        $rentInvoice->updatePaymentStatus();

        $rentInvoice->refresh();

        if ($rentInvoice->status === 'paid') {
            return redirect()->route('rent-invoices.show', $rentInvoice)
                ->with('info', 'Ankara hii imelipwa kikamilifu. Hakuna malipo mengine yanayohitajika.');
        }

        $pendingAmount = (float) $rentInvoice->payments()->where('status', 'pending')->sum('amount');
        $availableBalance = max(0, (float) $rentInvoice->total_amount
            - (float) $rentInvoice->paid_amount - $pendingAmount);

        if ($availableBalance <= 0) {
            return redirect()->route('rent-invoices.show', $rentInvoice)
                ->with('info', 'Salio lote limeshawasilishwa kwa uthibitisho. Tafadhali subiri kabla ya kuwasilisha ombi jingine.');
        }

        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:'.$availableBalance,
            ],

            'payment_method' => [
                'required',
                'in:cash,bank,mobile_money,card,other',
            ],

            'network_provider' => [
                'required_if:payment_method,mobile_money,bank',
                'string',
                'max:30',
                Rule::in([
                    'mpesa', 'tigo', 'airtel', 'halopesa', 'selcom',
                    'azam', 'ttcl', 'nmbwallet', 'bank',
                ]),
            ],

            'payer_phone' => [
                'required',
                'string',
                'regex:/^(\+255|0)[67][0-9]{8}$/',
            ],

            'transaction_reference' => [
                'required',
                'string',
                'max:255',
                'unique:payments,transaction_reference',
            ],

            'payment_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

        ]);

        $amount = (float) $validated['amount'];
        $payerPhone = preg_replace('/\s+/', '', trim($validated['payer_phone']));
        if (str_starts_with($payerPhone, '0')) {
            $payerPhone = '+255'.substr($payerPhone, 1);
        }

        $payment = DB::transaction(function () use (
            $validated,
            $rentInvoice,
            $amount,
            $payerPhone
        ) {
            // Lock the invoice before calculating its balance. This closes a
            // race where two browser tabs could both submit the same final
            // balance before either payment had been approved.
            $invoice = RentInvoice::query()
                ->lockForUpdate()
                ->findOrFail($rentInvoice->id);

            if (in_array($invoice->status, ['paid', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'amount' => 'Ankara hii haiwezi kupokea malipo kwa sasa.',
                ]);
            }

            $committed = (float) $invoice->payments()
                ->where('status', 'paid')
                ->sum('amount');

            // Pending requests reserve part of the balance until they are
            // approved, failed, or reversed. That prevents duplicate claims.
            $reserved = (float) $invoice->payments()
                ->where('status', 'pending')
                ->sum('amount');

            $availableBalance = max(
                0,
                (float) $invoice->total_amount - $committed - $reserved
            );

            if ($amount > $availableBalance) {
                throw ValidationException::withMessages([
                    'amount' => 'Kiasi kinazidi salio linalopatikana la TZS '
                        . number_format($availableBalance, 2) . '.',
                ]);
            }

            return Payment::create([
                'rent_invoice_id' => $invoice->id,
                'lease_id' => $invoice->lease_id,
                'tenant_id' => $invoice->tenant_id,
                'amount' => $amount,
                'payment_for' => 'rent',
                'payment_method' => $validated['payment_method'],
                'network_provider' => $validated['network_provider'] ?? null,
                'payer_phone' => $payerPhone,
                'transaction_reference' =>
                    $validated['transaction_reference'] ?? null,
                'payment_date' => $validated['payment_date'],
                'due_date' => $invoice->due_date,
                'billing_month' => $invoice->billing_month,
                'status' => 'pending',
                'paid_at' => null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        // Send SMS confirmation that payment request was received
        try {
            $tenant        = $payment->tenant;
            $propertyTitle = $payment->lease?->property?->title ?? 'Nyumba';
            $amountFmt     = number_format($amount, 0, '.', ',');
            $method        = match ($validated['payment_method']) {
                'bank'         => 'Benki',
                'mobile_money' => match ($validated['network_provider'] ?? '') {
                    'mpesa'     => 'M-Pesa (Vodacom)',
                    'tigo'      => 'TigoPesa',
                    'airtel'    => 'Airtel Money',
                    'halopesa'  => 'HaloPesa',
                    'selcom'    => 'Selcom',
                    'azam'      => 'Azam Pay',
                    'ttcl'      => 'T-Pesa (TTCL)',
                    'nmbwallet' => 'NMB Wallet',
                    default     => 'Simu',
                },
                'cash'         => 'Nkunde',
                default        => ucfirst($validated['payment_method']),
            };

            if ($tenant && $payerPhone) {
                app(\App\Services\SmsService::class)->send(
                    $payerPhone,
                    "PangaNyumba: Ombi la malipo ya TZS {$amountFmt} ({$method}) kwa \"{$propertyTitle}\" " .
                    "limepokelewa (#{$payment->id}) na linasubiri uthibitisho. Angalia hali kwenye akaunti yako."
                );
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Payment submission SMS failed: ' . $e->getMessage());
        }

        $successMessage = $rentInvoice->contract_months
            ? 'Ombi lako la malipo limepokelewa na linasubiri uthibitisho. Mkataba wa miezi '.$rentInvoice->contract_months.' utafunguka baada ya kiasi chote kulipwa na kuthibitishwa.'
            : 'Ombi lako la malipo limepokelewa na linasubiri uthibitisho. Utapata taarifa baada ya kukaguliwa.';

        return redirect()
            ->route('rent-payments.show', [
                'payment' => $payment,
            ])
            ->with('success', $successMessage);
    }

    public function show(
        Request $request,
        Payment $payment
    ) {
        $payment->load([
            'rentInvoice',
            'tenant',
            'lease.property',
        ]);

        $this->authorizePayment(
            $request,
            $payment
        );

        return view(
            'rent-payments.show',
            compact('payment')
        );
    }

    public function markPaid(
        Request $request,
        Payment $payment
    ) {
        $this->authorizeManagement($request);

        // Re-fetch inside transaction to get fresh state after lock
        [$paid, $newlyConfirmed] = DB::transaction(function () use ($payment) {

            $payment = Payment::lockForUpdate()
                ->with(['rentInvoice', 'tenant', 'lease.property'])
                ->findOrFail($payment->id);

            if ($payment->status === 'paid') {
                return [$payment, false];
            }

            if ($payment->status !== 'pending') {
                abort(422, 'Malipo yanayoweza kukubaliwa ni ya hali ya "pending" tu.');
            }

            $invoice = RentInvoice::lockForUpdate()
                ->findOrFail($payment->rent_invoice_id);

            if ($invoice->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'payment' => 'Ankara hii imefungwa. Malipo hayawezi kuthibitishwa; wasiliana na msimamizi.',
                ]);
            }

            $existingPaid = (float) $invoice
                ->payments()
                ->where('status', 'paid')
                ->where('id', '!=', $payment->id)
                ->sum('amount');

            $newPaidTotal = $existingPaid + (float) $payment->amount;

            if ($newPaidTotal > (float) $invoice->total_amount) {
                abort(422, 'Kiasi cha malipo kinazidi jumla ya ankara.');
            }

            $payment->update([
                'status'         => 'paid',
                'paid_at'        => now(),
                'receipt_number' => $payment->receipt_number ?? $this->generateReceiptNumber(),
            ]);

            $invoice->updatePaymentStatus();

            return [$payment, true];
        });

        if ($newlyConfirmed) {
            try {
                app(ApplicationAlertService::class)->paymentConfirmed($paid->fresh(['tenant', 'lease.property', 'rentInvoice']));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Payment confirmation SMS failed: ' . $e->getMessage());
            }
        }

        return back()->with('success', $newlyConfirmed
            ? 'Malipo yamethibitishwa. Mpangaji amepata taarifa ya uthibitisho.'
            : 'Malipo haya yalikuwa tayari yamethibitishwa. Hakuna taarifa nyingine iliyotumwa.');
    }

    public function markFailed(
        Request $request,
        Payment $payment
    ) {
        $this->authorizeManagement(
            $request
        );

        DB::transaction(function () use ($payment): void {
            $payment = Payment::query()
                ->lockForUpdate()
                ->with('rentInvoice')
                ->findOrFail($payment->id);

            abort_if($payment->status === 'paid', 422, 'Malipo yaliyothibitishwa hayawezi kuwekwa failed.');
            abort_unless($payment->status === 'pending', 422, 'Ni malipo ya pending pekee yanaweza kufeli.');

            $payment->update(['status' => 'failed']);
            $payment->rentInvoice?->updatePaymentStatus();
        });

        return back()->with(
            'success',
            'Malipo yamewekewa hali ya kushindwa. Kiasi hicho kimeachiliwa na kinaweza kulipwa tena.'
        );
    }

    public function reverse(
        Request $request,
        Payment $payment
    ) {
        $this->authorizeManagement(
            $request
        );

        DB::transaction(function () use ($payment) {
            $payment = Payment::query()
                ->lockForUpdate()
                ->with('rentInvoice')
                ->findOrFail($payment->id);

            abort_unless($payment->status === 'paid', 422, 'Ni malipo yaliyothibitishwa pekee yanaweza kurudishwa.');

            $payment->update([
                'status' => 'reversed',
                'paid_at' => null,
            ]);

            if ($payment->rentInvoice) {
                $payment->rentInvoice
                    ->updatePaymentStatus();
            }
        });

        return back()->with(
            'success',
            'Malipo yamerudishwa na salio la ankara limekokotolewa upya.'
        );
    }

    public function receipt(
        Request $request,
        Payment $payment
    ) {
        $payment->load([
            'rentInvoice',
            'tenant',
            'lease.property',
        ]);

        $this->authorizePayment(
            $request,
            $payment
        );

        if ($payment->status !== 'paid') {
            return back()->with(
                'error',
                'Receipt is available only for paid payments.'
            );
        }

        return view(
            'rent-payments.receipt',
            compact('payment')
        );
    }

    private function authorizeInvoice(
        Request $request,
        RentInvoice $invoice
    ): void {
        $user = $request->user();

        if ($user->hasAnyRole([
            'admin',
            'property_manager',
        ])) {
            return;
        }

        if (
            $user->hasRole('tenant')
            && $invoice->tenant_id === $user->id
        ) {
            return;
        }

        if ($user->hasRole('owner')) {

            $invoice->loadMissing(
                'lease.property'
            );

            if (
                $invoice->lease?->property?->owner_id
                === $user->id
            ) {
                return;
            }
        }

        abort(403);
    }

    private function authorizePayment(
        Request $request,
        Payment $payment
    ): void {
        $user = $request->user();

        if ($user->hasAnyRole([
            'admin',
            'property_manager',
        ])) {
            return;
        }

        if (
            $payment->tenant_id === $user->id
        ) {
            return;
        }

        if (
            $user->hasRole('owner')
            && $payment->lease?->property?->owner_id
                === $user->id
        ) {
            return;
        }

        abort(403);
    }

    private function authorizeManagement(
        Request $request
    ): void {
        abort_unless(
            $request->user()->hasAnyRole([
                'admin',
                'property_manager',
            ]),
            403
        );
    }

    private function generateReceiptNumber(): string
    {
        do {
            $number =
                'RCT-' .
                now()->format('Ym') .
                '-' .
                strtoupper(
                    substr(
                        bin2hex(random_bytes(5)),
                        0,
                        8
                    )
                );
        } while (
            Payment::where(
                'receipt_number',
                $number
            )->exists()
        );

        return $number;
    }
}

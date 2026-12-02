<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\RentInvoice;
use App\Services\ApplicationAlertService;
use App\Services\SelcomGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SelcomPaymentController extends Controller
{
    public function initiate(Request $request, RentInvoice $rentInvoice, SelcomGateway $gateway)
    {
        abort_unless($request->user()->hasRole('tenant') && $request->user()->id === $rentInvoice->tenant_id, 403);
        if (! $gateway->configured()) {
            return redirect()->route('rent-invoices.show', $rentInvoice)
                ->with('error', 'Malipo ya moja kwa moja bado hayajawezeshwa na msimamizi. Tumia njia nyingine ya malipo kwa sasa.');
        }
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'payer_phone' => ['required', 'regex:/^(\+255|0)[67][0-9]{8}$/'],
        ]);
        $phone = preg_replace('/\s+/', '', $data['payer_phone']);
        $phone = str_starts_with($phone, '0') ? '+255'.substr($phone, 1) : $phone;

        $payment = DB::transaction(function () use ($rentInvoice, $data, $phone) {
            $invoice = RentInvoice::query()->lockForUpdate()->findOrFail($rentInvoice->id);
            if ($invoice->status === 'cancelled' || $invoice->status === 'paid') {
                throw ValidationException::withMessages(['amount' => 'Ankara hii haiwezi kupokea malipo kwa sasa.']);
            }
            $paid = (float) $invoice->payments()->where('status', 'paid')->sum('amount');
            $pending = (float) $invoice->payments()->where('status', 'pending')->sum('amount');
            $balance = max(0, (float) $invoice->total_amount - $paid - $pending);
            if ((float) $data['amount'] > $balance) {
                throw ValidationException::withMessages(['amount' => 'Kiasi kinazidi salio la TZS '.number_format($balance, 0).'.']);
            }

            return Payment::create([
                'rent_invoice_id' => $invoice->id,
                'lease_id' => $invoice->lease_id,
                'tenant_id' => $invoice->tenant_id,
                'amount' => $data['amount'],
                'payment_for' => 'rent',
                'payment_method' => 'mobile_money',
                'network_provider' => 'selcom',
                'payer_phone' => $phone,
                'transaction_reference' => 'PN-'.Str::ulid(),
                'payment_date' => today(),
                'due_date' => $invoice->due_date,
                'billing_month' => $invoice->billing_month,
                'status' => 'pending',
                'notes' => 'Selcom USSD push',
            ]);
        });

        try {
            $result = $gateway->pushWallet($payment->transaction_reference, (string) $payment->id, (int) round((float) $payment->amount), $phone);
        } catch (\Throwable $exception) {
            // Network timeouts are ambiguous: keep the reservation pending so a retry cannot double-charge.
            Log::warning('Selcom initiation result is uncertain.', ['payment_id' => $payment->id, 'error' => $exception->getMessage()]);

            return redirect()->route('rent-payments.show', $payment)->with('info', 'Ombi limetumwa au linachunguzwa. Thibitisha kwenye simu yako na subiri ujumbe; usirudie ombi hili kwa sasa.');
        }

        if (in_array((string) $result['resultcode'], ['000', '111', '927', '999'], true)) {
            return redirect()->route('rent-payments.show', $payment)->with('success', 'Ombi la malipo limetumwa kwenye simu yako. Ingiza PIN kwenye menyu ya USSD; uthibitisho utaingia moja kwa moja baada ya mtandao kukamilisha malipo.');
        }

        $payment->update(['status' => 'failed']);
        $payment->rentInvoice?->updatePaymentStatus();

        return redirect()->route('rent-invoices.show', $rentInvoice)->with('error', 'Mtandao umekataa kuanzisha malipo. Hakuna kiasi kilichothibitishwa; unaweza kujaribu tena.');
    }

    public function lookup(Request $request, SelcomGateway $gateway)
    {
        if (! $gateway->validCallbackToken($request->bearerToken())) {
            return response()->json(['resultcode' => '403', 'result' => 'FAIL', 'message' => 'Unauthorized'], 401);
        }
        $data = $request->validate(['utilityref' => ['required', 'string'], 'amount' => ['nullable', 'numeric']]);
        $payment = Payment::with('rentInvoice')->find((int) $data['utilityref']);
        if (! $payment || $payment->network_provider !== 'selcom' || $payment->status !== 'pending' || ! $payment->rentInvoice || $payment->rentInvoice->status === 'cancelled') {
            return response()->json(['reference' => $data['utilityref'], 'resultcode' => '010', 'result' => 'FAILED', 'message' => 'Ankara haipatikani au haipokei malipo.']);
        }
        if (isset($data['amount']) && abs((float) $data['amount'] - (float) $payment->amount) > 0.01) {
            return response()->json(['reference' => $data['utilityref'], 'resultcode' => '012', 'result' => 'FAILED', 'message' => 'Kiasi hakilingani.']);
        }

        return response()->json(['reference' => $data['utilityref'], 'resultcode' => '000', 'result' => 'SUCCESS', 'message' => 'Ankara ya PangaNyumba', 'amount' => $payment->amount]);
    }

    public function validatePayment(Request $request, SelcomGateway $gateway)
    {
        if (! $gateway->validCallbackToken($request->bearerToken())) {
            return response()->json(['resultcode' => '403', 'result' => 'FAIL', 'message' => 'Unauthorized'], 401);
        }
        $data = $request->validate([
            'utilityref' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
            'transid' => ['required', 'string', 'max:100'],
            'msisdn' => ['required', 'string', 'max:30'],
        ]);
        $payment = Payment::with('rentInvoice')->find((int) $data['utilityref']);
        $validPhone = $payment && $this->normalizePhone($payment->payer_phone) === $this->normalizePhone($data['msisdn']);
        if (! $payment || $payment->network_provider !== 'selcom' || $payment->status !== 'pending'
            || ! $payment->rentInvoice || $payment->rentInvoice->status === 'cancelled'
            || ! $validPhone
            || ((float) $data['amount'] > 0 && abs((float) $data['amount'] - (float) $payment->amount) > 0.01)) {
            return response()->json(['reference' => $data['reference'] ?? $data['transid'], 'resultcode' => '012', 'result' => 'FAILED', 'message' => 'Malipo hayalingani na ombi la PangaNyumba.']);
        }

        return response()->json([
            'reference' => $data['reference'] ?? $data['transid'],
            'resultcode' => '000',
            'result' => 'SUCCESS',
            'message' => 'Ombi la malipo limethibitishwa.',
            'amount' => $payment->amount,
        ]);
    }

    public function notify(Request $request, SelcomGateway $gateway)
    {
        if (! $gateway->validCallbackToken($request->bearerToken())) {
            return response()->json(['resultcode' => '403', 'result' => 'FAIL', 'message' => 'Unauthorized'], 401);
        }
        $data = $request->validate([
            'utilityref' => ['required', 'string'], 'amount' => ['required', 'numeric'],
            'transid' => ['required', 'string', 'max:100'], 'reference' => ['nullable', 'string', 'max:100'],
            'msisdn' => ['required', 'string', 'max:30'],
        ]);
        $confirmed = DB::transaction(function () use ($data) {
            $payment = Payment::query()->lockForUpdate()->find((int) $data['utilityref']);
            if (! $payment || $payment->network_provider !== 'selcom' || $payment->status === 'failed' || $payment->status === 'reversed') {
                return null;
            }
            $invoice = RentInvoice::query()->lockForUpdate()->find($payment->rent_invoice_id);
            if (! $invoice || $invoice->status === 'cancelled'
                || abs((float) $data['amount'] - (float) $payment->amount) > 0.01
                || $this->normalizePhone($payment->payer_phone) !== $this->normalizePhone($data['msisdn'])) {
                return null;
            }
            if ($payment->status === 'paid') {
                return $payment->gateway_transaction_id === $data['transid']
                    ? [$payment, false]
                    : null;
            }
            if (Payment::query()
                ->where('gateway_transaction_id', $data['transid'])
                ->where('id', '!=', $payment->id)
                ->exists()) {
                return null;
            }
            if (! empty($data['reference']) && Payment::query()
                ->where('gateway_reference', $data['reference'])
                ->where('id', '!=', $payment->id)
                ->exists()) {
                return null;
            }
            $total = (float) $invoice->payments()->where('status', 'paid')->where('id', '!=', $payment->id)->sum('amount') + (float) $payment->amount;
            if ($total > (float) $invoice->total_amount) {
                return null;
            }
            $payment->update([
                'status' => 'paid', 'paid_at' => now(), 'payment_date' => today(),
                'gateway_transaction_id' => $data['transid'],
                'gateway_reference' => $data['reference'] ?? null,
                'receipt_number' => $payment->receipt_number ?? 'RCT-SEL-'.$payment->id,
            ]);
            $invoice->updatePaymentStatus();

            return [$payment, true];
        });
        if (! $confirmed) {
            return response()->json(['reference' => $data['reference'] ?? $data['transid'], 'resultcode' => '012', 'result' => 'FAILED', 'message' => 'Malipo hayajalingana na ankara.']);
        }
        [$payment, $newlyPaid] = $confirmed;
        if ($newlyPaid) {
            try {
                app(ApplicationAlertService::class)->paymentConfirmed($payment->fresh(['tenant', 'lease.property', 'rentInvoice']));
            } catch (\Throwable $e) {
                Log::warning('Selcom payment notification failed.', ['payment_id' => $payment->id]);
            }
        }

        return response()->json(['reference' => $data['reference'] ?? $data['transid'], 'resultcode' => '000', 'result' => 'SUCCESS', 'message' => 'Malipo yamepokelewa.']);
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        return str_starts_with($digits, '0') ? '255'.substr($digits, 1) : $digits;
    }
}

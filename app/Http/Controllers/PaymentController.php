<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\RentInvoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Payment::query()
            ->with(['lease.property', 'tenant', 'rentInvoice'])
            ->latest('payment_date');

        if ($user->hasRole('tenant')) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->hasRole('owner')) {
            $query->whereHas('lease.property', function ($propertyQuery) use ($user) {
                $propertyQuery->where('owner_id', $user->id);
            });
        } elseif (! $user->hasAnyRole(['admin', 'property_manager', 'agent'])) {
            $query->whereRaw('1 = 0');
        }

        $payments = $query->paginate(20)->withQueryString();

        return view('payments.index', compact('payments', 'user'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        $query = Lease::query()
            ->with(['property', 'tenant'])
            ->where('status', 'active');

        if ($user->hasRole('tenant')) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->hasRole('owner')) {
            $query->whereHas('property', function ($propertyQuery) use ($user) {
                $propertyQuery->where('owner_id', $user->id);
            });
        } elseif (! $user->hasAnyRole(['admin', 'property_manager'])) {
            $query->whereRaw('1 = 0');
        }

        $leases = $query->latest()->get();

        return view('payments.create', compact('leases'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lease_id' => ['required', 'integer', 'exists:leases,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_for' => ['required', 'in:rent,security_deposit,late_fee,other'],
            'payment_method' => ['required', 'in:cash,bank,mobile_money,card,other'],
            'transaction_reference' => ['nullable', 'string', 'max:255', 'unique:payments,transaction_reference'],
            'payment_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'billing_month' => ['nullable', 'date_format:Y-m'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $lease = Lease::with('property')->findOrFail($validated['lease_id']);
        $user = $request->user();

        if ($user->hasRole('tenant')) {
            abort_unless((int) $lease->tenant_id === (int) $user->id, 403);
        } elseif ($user->hasRole('owner')) {
            abort_unless((int) $lease->property?->owner_id === (int) $user->id, 403);
        } elseif (! $user->hasAnyRole(['admin', 'property_manager'])) {
            abort(403);
        }

        $payment = Payment::create([
            'lease_id' => $lease->id,
            'tenant_id' => $lease->tenant_id,
            'amount' => $validated['amount'],
            'payment_for' => $validated['payment_for'],
            'payment_method' => $validated['payment_method'],
            'transaction_reference' => $validated['transaction_reference'] ?? null,
            'payment_date' => $validated['payment_date'],
            'due_date' => $validated['due_date'] ?? null,
            'billing_month' => $validated['billing_month'] ?? null,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Payment recorded successfully and is awaiting approval.');
    }

    public function show(Request $request, Payment $payment): View
    {
        $payment->load(['lease.property', 'tenant', 'rentInvoice']);
        $this->authorizePayment($request, $payment);
        $user = $request->user();

        return view('payments.show', compact('payment', 'user'));
    }

    public function markPaid(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizeManagement($request);

        DB::transaction(function () use ($payment) {
            $payment = Payment::query()
                ->lockForUpdate()
                ->with('rentInvoice')
                ->findOrFail($payment->id);

            if ($payment->status === 'paid') {
                return;
            }

            abort_unless(
                $payment->status === 'pending',
                422,
                'Only pending payments can be marked as paid.'
            );

            if ($payment->rent_invoice_id) {
                $invoice = RentInvoice::query()
                    ->lockForUpdate()
                    ->findOrFail($payment->rent_invoice_id);

                $alreadyPaid = (float) $invoice->payments()
                    ->where('status', 'paid')
                    ->where('id', '!=', $payment->id)
                    ->sum('amount');

                abort_if(
                    $alreadyPaid + (float) $payment->amount > (float) $invoice->total_amount,
                    422,
                    'Payment would exceed invoice total.'
                );
            }

            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'receipt_number' => $payment->receipt_number
                    ?? $this->generateReceiptNumber(),
            ]);

            $payment->rentInvoice?->updatePaymentStatus();
        });

        return back()->with('success', 'Payment marked as paid successfully.');
    }

    public function markFailed(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizeManagement($request);

        abort_if(
            $payment->status === 'paid',
            422,
            'A paid payment cannot be marked as failed.'
        );

        $payment->update(['status' => 'failed']);
        $payment->rentInvoice?->updatePaymentStatus();

        return back()->with('success', 'Payment marked as failed.');
    }

    public function reverse(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizeManagement($request);

        abort_unless(
            $payment->status === 'paid',
            422,
            'Only paid payments can be reversed.'
        );

        DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => 'reversed',
                'paid_at' => null,
            ]);

            $payment->rentInvoice?->updatePaymentStatus();
        });

        return back()->with('success', 'Payment reversed successfully.');
    }

    private function authorizePayment(Request $request, Payment $payment): void
    {
        $user = $request->user();

        if ($user->hasAnyRole(['admin', 'property_manager', 'agent'])) {
            return;
        }

        if ((int) $payment->tenant_id === (int) $user->id) {
            return;
        }

        if (
            $user->hasRole('owner') &&
            (int) $payment->lease?->property?->owner_id === (int) $user->id
        ) {
            return;
        }

        abort(403);
    }

    private function authorizeManagement(Request $request): void
    {
        abort_unless(
            $request->user()->hasAnyRole(['admin', 'property_manager']),
            403
        );
    }

    private function generateReceiptNumber(): string
    {
        do {
            $number = 'RCT-' . now()->format('Ym') . '-' . strtoupper(Str::random(8));
        } while (Payment::where('receipt_number', $number)->exists());

        return $number;
    }
}

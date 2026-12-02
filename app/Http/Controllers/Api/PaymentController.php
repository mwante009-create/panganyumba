<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\RentInvoice;
use App\Services\ApplicationAlertService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Payment::with([
            'tenant:id,name,email,phone',
            'lease.property',
        ]);

        if ($user->hasRole('tenant')) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->hasRole('owner')) {
            $query->whereHas('lease.property', function ($q) use ($user) {
                $q->where('owner_id', $user->id);
            });
        } elseif ($user->hasRole('agent')) {
            $query->whereHas('lease.property', function ($q) use ($user) {
                $q->where('listed_by_id', $user->id);
            });
        } elseif (! $user->hasAnyRole(['admin', 'property_manager'])) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view payments.',
            ], 403);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_for')) {
            $query->where('payment_for', $request->payment_for);
        }

        return response()->json([
            'success' => true,
            'data' => $query->latest('payment_date')->paginate(15),
        ]);
    }

    public function store(
        Request $request,
        Lease $lease
    ): JsonResponse {
        $user = $request->user();

        if (! $user->hasPermission('create_payment')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create payments.',
            ], 403);
        }

        if ($lease->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Payments can only be created for active leases.',
            ], 422);
        }

        $lease->loadMissing('property');

        $canCreate =
            $lease->tenant_id === $user->id ||
            $user->hasAnyRole(['admin', 'property_manager']) ||
            (
                $user->hasRole('owner') &&
                (int) $lease->property?->owner_id === (int) $user->id
            );

        if (! $canCreate) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to create this payment.',
            ], 403);
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_for' => [
                'required',
                'in:rent,security_deposit,late_fee,other',
            ],
            'payment_method' => [
                'required',
                'in:cash,bank,mobile_money,card,other',
            ],
            'transaction_reference' => [
                'nullable',
                'string',
                'max:255',
                'unique:payments,transaction_reference',
            ],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'due_date' => ['nullable', 'date'],
            'billing_month' => [
                'nullable',
                'date_format:Y-m',
            ],
            'rent_invoice_id' => ['nullable', 'integer', 'exists:rent_invoices,id'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $payment = DB::transaction(function () use ($validated, $lease): Payment {
            $invoice = null;
            if (! empty($validated['rent_invoice_id'])) {
                $invoice = RentInvoice::query()
                    ->where('lease_id', $lease->id)
                    ->lockForUpdate()
                    ->findOrFail($validated['rent_invoice_id']);

                if ($invoice->tenant_id !== $lease->tenant_id || $validated['payment_for'] !== 'rent') {
                    throw ValidationException::withMessages([
                        'rent_invoice_id' => 'Ankara hii haiendani na kodi ya mkataba huu.',
                    ]);
                }

                if (in_array($invoice->status, ['paid', 'cancelled'], true)) {
                    throw ValidationException::withMessages([
                        'rent_invoice_id' => 'Ankara hii imelipwa au imefungwa.',
                    ]);
                }

                $paid = (float) $invoice->payments()->where('status', 'paid')->sum('amount');
                $pending = (float) $invoice->payments()->where('status', 'pending')->sum('amount');
                $available = max(0, (float) $invoice->total_amount - $paid - $pending);

                if ((float) $validated['amount'] > $available) {
                    throw ValidationException::withMessages([
                        'amount' => 'Kiasi kinazidi salio linaloweza kulipwa la TZS '.number_format($available, 2).'.',
                    ]);
                }
            }

            return Payment::create([
                'rent_invoice_id' => $invoice?->id,
                'lease_id' => $lease->id,
                'tenant_id' => $lease->tenant_id,
                'amount' => $validated['amount'],
                'payment_for' => $validated['payment_for'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference']
                    ?? 'PN-'.Str::upper(Str::random(12)),
                'payment_date' => $validated['payment_date'],
                'due_date' => $validated['due_date'] ?? null,
                'billing_month' => $validated['billing_month'] ?? $invoice?->billing_month,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Payment recorded successfully.',
            'payment' => $payment->load([
                'tenant',
                'lease.property',
            ]),
        ], 201);
    }

    public function show(
        Request $request,
        Payment $payment
    ): JsonResponse {
        $user = $request->user();

        $payment->load([
            'tenant',
            'lease.property',
        ]);

        $allowed =
            $payment->tenant_id === $user->id ||
            $user->hasRole(['admin', 'property_manager']) ||
            (
                $user->hasRole('agent') &&
                $payment->lease &&
                $payment->lease->property &&
                $payment->lease->property->listed_by_id === $user->id
            ) ||
            (
                $user->hasRole('owner') &&
                $payment->lease &&
                $payment->lease->property &&
                $payment->lease->property->owner_id === $user->id
            );

        if (! $allowed) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this payment.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'payment' => $payment,
        ]);
    }

    public function markPaid(
        Request $request,
        Payment $payment,
        ApplicationAlertService $alerts
    ): JsonResponse {
        if (! $request->user()->hasPermission('manage_payments')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to manage payments.',
            ], 403);
        }

        [$payment, $newlyPaid] = DB::transaction(function () use ($payment): array {
            $payment = Payment::query()->lockForUpdate()
                ->with(['rentInvoice', 'tenant', 'lease.property'])
                ->findOrFail($payment->id);

            if ($payment->status === 'paid') {
                return [$payment, false];
            }

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Ni malipo yanayosubiri uthibitisho pekee yanayoweza kukubaliwa.',
                ]);
            }

            $invoice = null;
            if ($payment->rent_invoice_id) {
                $invoice = RentInvoice::query()->lockForUpdate()->findOrFail($payment->rent_invoice_id);
                if ($invoice->status === 'cancelled') {
                    throw ValidationException::withMessages([
                        'payment' => 'Ankara hii imefungwa na malipo hayawezi kuthibitishwa.',
                    ]);
                }
                $alreadyPaid = (float) $invoice->payments()
                    ->where('status', 'paid')->where('id', '!=', $payment->id)->sum('amount');

                if ($alreadyPaid + (float) $payment->amount > (float) $invoice->total_amount) {
                    throw ValidationException::withMessages([
                        'payment' => 'Malipo haya yakizidishwa yatavuka jumla ya ankara.',
                    ]);
                }
            }

            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'receipt_number' => $payment->receipt_number ?? $this->generateReceiptNumber(),
            ]);
            $invoice?->updatePaymentStatus();

            return [$payment->fresh(['rentInvoice', 'tenant', 'lease.property']), true];
        });

        if ($newlyPaid) {
            $alerts->paymentConfirmed($payment);
        }

        return response()->json([
            'success' => true,
            'message' => $newlyPaid ? 'Payment confirmed.' : 'Payment was already confirmed.',
            'payment' => $payment->fresh(['rentInvoice', 'tenant', 'lease.property']),
        ]);
    }

    public function markFailed(
        Request $request,
        Payment $payment
    ): JsonResponse {
        if (! $request->user()->hasPermission('manage_payments')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to manage payments.',
            ], 403);
        }

        DB::transaction(function () use ($payment): void {
            $payment = Payment::query()->lockForUpdate()->with('rentInvoice')->findOrFail($payment->id);
            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Ni malipo yanayosubiri uthibitisho pekee yanayoweza kuwekwa kuwa yameshindwa.',
                ]);
            }

            $payment->update(['status' => 'failed', 'paid_at' => null]);
            $payment->rentInvoice?->updatePaymentStatus();
        });

        return response()->json([
            'success' => true,
            'message' => 'Payment marked as failed.',
            'payment' => $payment->fresh(),
        ]);
    }

    public function reverse(
        Request $request,
        Payment $payment
    ): JsonResponse {
        if (! $request->user()->hasPermission('manage_payments')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to manage payments.',
            ], 403);
        }

        DB::transaction(function () use ($payment): void {
            $payment = Payment::query()->lockForUpdate()->with('rentInvoice')->findOrFail($payment->id);
            if ($payment->status !== 'paid') {
                throw ValidationException::withMessages([
                    'payment' => 'Malipo yaliyothibitishwa pekee yanaweza kurejeshwa.',
                ]);
            }

            $payment->update(['status' => 'reversed', 'paid_at' => null]);
            $payment->rentInvoice?->updatePaymentStatus();
        });

        return response()->json([
            'success' => true,
            'message' => 'Payment reversed successfully.',
            'payment' => $payment->fresh(['rentInvoice', 'tenant', 'lease.property']),
        ]);
    }

    private function generateReceiptNumber(): string
    {
        do {
            $number = 'RCT-'.now()->format('Ym').'-'.Str::upper(Str::random(8));
        } while (Payment::where('receipt_number', $number)->exists());

        return $number;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\RentInvoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RentInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = RentInvoice::query()
            ->with([
                'lease.property',
                'tenant',
                'payments',
            ])
            ->latest('issue_date');

        if ($user->hasRole('tenant')) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->hasRole('owner')) {
            $query->whereHas('lease.property', function ($propertyQuery) use ($user) {
                $propertyQuery->where('owner_id', $user->id);
            });
        } elseif ($user->hasAnyRole(['admin', 'property_manager'])) {
            // Admin and property manager can see all invoices.
        } else {
            $query->whereRaw('1 = 0');
        }

        $invoices = $query->paginate(20);

        return view('rent-invoices.index', compact('invoices'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            $user->hasAnyRole(['admin', 'property_manager']),
            403
        );

        $leases = Lease::query()
            ->with([
                'property',
                'tenant',
            ])
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('rent-invoices.create', compact('leases'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user->hasAnyRole(['admin', 'property_manager']),
            403
        );

        $validated = $request->validate([
            'lease_id' => [
                'required',
                'integer',
                'exists:leases,id',
            ],
            'billing_month' => [
                'required',
                'date_format:Y-m',
            ],
            'issue_date' => [
                'required',
                'date',
            ],
            'due_date' => [
                'required',
                'date',
                'after_or_equal:issue_date',
            ],
            'rent_amount' => [
                'required',
                'numeric',
                'min:0',
            ],
            'late_fee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $lease = Lease::with([
            'property',
            'tenant',
        ])->findOrFail($validated['lease_id']);

        abort_unless(
            $lease->status === 'active',
            422,
            'Only active leases can have rent invoices.'
        );

        $alreadyExists = RentInvoice::query()
            ->where('lease_id', $lease->id)
            ->where('billing_month', $validated['billing_month'])
            ->whereNull('contract_months')
            ->exists();

        if ($alreadyExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'billing_month' => 'An invoice already exists for this lease and billing month.',
                ]);
        }

        $lateFee = (float) ($validated['late_fee'] ?? 0);
        $rentAmount = (float) $validated['rent_amount'];
        $totalAmount = $rentAmount + $lateFee;

        $invoice = RentInvoice::create([
            'lease_id' => $lease->id,
            'tenant_id' => $lease->tenant_id,
            'invoice_number' => $this->generateInvoiceNumber(),
            'billing_month' => $validated['billing_month'],
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'rent_amount' => $rentAmount,
            'late_fee' => $lateFee,
            'total_amount' => $totalAmount,
            'paid_amount' => 0,
            'status' => 'unpaid',
            'paid_at' => null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('rent-invoices.show', $invoice)
            ->with('success', 'Rent invoice created successfully.');
    }

    public function show(
        Request $request,
        RentInvoice $rentInvoice
    ): View {
        $this->authorizeInvoice($request, $rentInvoice);

        if ($rentInvoice->status !== 'cancelled') {
            $rentInvoice->updatePaymentStatus();
            $rentInvoice->refresh();
        }

        $rentInvoice->load([
            'lease.property',
            'tenant',
            'payments',
        ]);

        $pendingAmount = (float) $rentInvoice->payments->where('status', 'pending')->sum('amount');
        $availableBalance = max(0, (float) $rentInvoice->total_amount
            - (float) $rentInvoice->paid_amount - $pendingAmount);

        return view('rent-invoices.show', compact('rentInvoice', 'pendingAmount', 'availableBalance'));
    }

    public function destroy(
        Request $request,
        RentInvoice $rentInvoice
    ): RedirectResponse {
        $user = $request->user();

        abort_unless(
            $user->hasAnyRole(['admin', 'property_manager']),
            403
        );

        if ($rentInvoice->payments()->exists()) {
            return back()->with(
                'error',
                'This invoice cannot be deleted because it already has payments.'
            );
        }

        $rentInvoice->delete();

        return redirect()
            ->route('rent-invoices.index')
            ->with('success', 'Rent invoice deleted successfully.');
    }

    private function authorizeInvoice(
        Request $request,
        RentInvoice $rentInvoice
    ): void {
        $user = $request->user();

        if ($user->hasAnyRole(['admin', 'property_manager'])) {
            return;
        }

        if (
            $user->hasRole('tenant') &&
            $rentInvoice->tenant_id === $user->id
        ) {
            return;
        }

        if ($user->hasRole('owner')) {
            $ownerId = $rentInvoice
                ->lease
                ?->property
                ?->owner_id;

            if ($ownerId === $user->id) {
                return;
            }
        }

        abort(403);
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $number = 'INV-' .
                now()->format('Ym') .
                '-' .
                strtoupper(Str::random(6));
        } while (
            RentInvoice::where(
                'invoice_number',
                $number
            )->exists()
        );

        return $number;
    }
}

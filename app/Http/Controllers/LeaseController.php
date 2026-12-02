<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Property;
use App\Models\RentInvoice;
use App\Models\RentalApplication;
use App\Services\ApplicationAlertService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LeaseController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if ($user->hasRole('tenant')) {
            $leases = Lease::with(['property', 'tenant', 'application'])
                ->where('tenant_id', $user->id)
                ->latest()
                ->paginate(10);
        } elseif ($user->hasRole('owner')) {
            $leases = Lease::with(['property', 'tenant', 'application'])
                ->whereHas('property', function ($query) use ($user) {
                    $query->where('owner_id', $user->id);
                })
                ->latest()
                ->paginate(10);
        } elseif ($user->hasAnyRole(['admin', 'property_manager', 'agent'])) {
            $leases = Lease::with(['property', 'tenant', 'application'])
                ->latest()
                ->paginate(10);
        } else {
            abort(403);
        }

        foreach ($leases as $lease) {
            $lease->refreshStatus();
        }

        return view('leases.index', compact('leases', 'user'));
    }

    public function show(Lease $lease): View
    {
        $user = Auth::user();

        $lease->load([
            'property.owner',
            'tenant',
            'application',
            'payments' => fn ($query) => $query->latest(),
        ]);

        $lease->refreshStatus();
        $this->authorizeView($user, $lease);

        return view('leases.show', compact('lease', 'user'));
    }

    /**
     * Show the contract page for the selected term.
     *
     * A contract belongs to a specific term invoice. This avoids combining
     * unrelated monthly payments with a new tenancy term.
     * The total is always months × monthly_rent — no manual entry needed.
     */
    public function contract(Request $request, Lease $lease): View|RedirectResponse
    {
        $validated = $request->validate([
            'months' => ['nullable', 'integer', 'min:1', 'max:24'],
        ]);

        $lease->load(['property.owner', 'tenant', 'application']);
        $this->authorizeView($request->user(), $lease);

        $months         = (int) ($validated['months'] ?? 3);
        $invoice = RentInvoice::query()
            ->where('lease_id', $lease->id)
            ->where('contract_months', $months)
            ->whereDate('contract_start_date', $lease->start_date)
            ->latest()
            ->first();

        if (! $invoice) {
            return redirect()
                ->route('leases.show', $lease)
                ->with('warning', 'Bado hakuna ankara ya mkataba wa miezi '.$months.'. Tumia sehemu ya mkataba hapa chini kutengeneza ankara, kisha lipa kupitia njia zilizoonyeshwa.')
                ->withFragment('contract-section');
        }

        if ($invoice->status === 'cancelled') {
            return redirect()
                ->route('leases.show', $lease)
                ->with('warning', 'Ankara ya awali ya mkataba ilifutwa. Tengeneza ankara mpya kwenye sehemu ya mkataba ili uendelee.')
                ->withFragment('contract-section');
        }

        $invoice->updatePaymentStatus();
        $invoice->refresh();

        if ($invoice->status !== 'paid') {
            $paidRent = (float) $invoice->paid_amount;
            $pendingAmount = (float) $invoice->payments()->where('status', 'pending')->sum('amount');
            $remaining = max(0, (float) $invoice->total_amount - $paidRent);

            $message = $pendingAmount > 0
                ? 'Malipo ya TZS '.number_format($pendingAmount, 0, '.', ',').' yanasubiri kuthibitishwa. Mkataba utafunguka baada ya salio lote kuthibitishwa; tafadhali usitume malipo yale yale tena.'
                : ($paidRent > 0
                    ? 'Tumepokea TZS '.number_format($paidRent, 0, '.', ',').'. Lipa salio la TZS '.number_format($remaining, 0, '.', ',').' na subiri uthibitisho ili kufungua mkataba.'
                    : 'Bado hujalipa ankara ya mkataba. Lipa ankara hii na subiri uthibitisho wa malipo ndipo mkataba ufunguke.');

            return redirect()
                ->route('rent-invoices.show', $invoice)
                ->with('info', $message);
        }

        $requiredAmount = (float) $invoice->total_amount;
        $paidRent = (float) $invoice->paid_amount;
        $balanceAmount = max(0, $requiredAmount - $paidRent);
        $contractStartDate = $lease->start_date->copy();
        $contractEndDate   = $contractStartDate->copy()
            ->addMonthsNoOverflow($months)
            ->subDay();

        return view('leases.contract', compact(
            'lease',
            'months',
            'paidRent',
            'requiredAmount',
            'balanceAmount',
            'contractStartDate',
            'contractEndDate'
        ));
    }

    /** Create exactly one payable invoice for the requested contract term. */
    public function createContractInvoice(Request $request, Lease $lease): RedirectResponse
    {
        $validated = $request->validate([
            'months' => ['required', 'integer', 'min:1', 'max:24'],
        ]);

        $this->authorizeView($request->user(), $lease);
        if ($lease->status !== 'active') {
            return back()->with('warning', 'Mkataba huu si hai tena, hivyo hauwezi kutengeneza ankara mpya. Wasiliana na msimamizi kwa msaada.');
        }

        $months = (int) $validated['months'];
        $invoice = DB::transaction(function () use ($lease, $months): RentInvoice {
            $lockedLease = Lease::query()->lockForUpdate()->findOrFail($lease->id);

            $existing = RentInvoice::query()
                ->where('lease_id', $lockedLease->id)
                ->where('contract_months', $months)
                ->whereDate('contract_start_date', $lockedLease->start_date)
                ->where('status', '!=', 'cancelled')
                ->latest()
                ->first();

            if ($existing) {
                return $existing;
            }

            $total = round((float) $lockedLease->monthly_rent * $months, 2);

            return RentInvoice::create([
                'lease_id' => $lockedLease->id,
                'tenant_id' => $lockedLease->tenant_id,
                'invoice_number' => $this->generateContractInvoiceNumber(),
                'billing_month' => $lockedLease->start_date->format('Y-m'),
                'contract_months' => $months,
                'contract_start_date' => $lockedLease->start_date,
                'issue_date' => now()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'rent_amount' => $total,
                'late_fee' => 0,
                'total_amount' => $total,
                'paid_amount' => 0,
                'status' => 'unpaid',
                'notes' => "Kodi ya miezi {$months}: TZS ".number_format((float) $lockedLease->monthly_rent, 2)." × {$months}.",
            ]);
        });

        if ($invoice->status !== 'cancelled') {
            $invoice->updatePaymentStatus();
            $invoice->refresh();
        }

        if ($invoice->status === 'paid') {
            return redirect()->route('leases.contract', ['lease' => $lease, 'months' => $months])
                ->with('success', 'Mkataba wako uko tayari.');
        }

        return redirect()
            ->route('rent-payments.create', $invoice)
            ->with('success', 'Ankara ya mkataba imetengenezwa. Unaweza kulipa kwa awamu, lakini mkataba utatoka baada ya jumla kulipwa na kuthibitishwa.');
    }

    public function create(RentalApplication $application): View|RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->hasPermission('manage_applications'), 403);

        $application->load(['property', 'tenant', 'lease']);
        $this->authorizeManage($user, $application->property);

        if ($application->status !== 'approved') {
            return redirect()
                ->route('applications.show', $application)
                ->with('error', 'Lease inaweza kutengenezwa kwa approved application tu.');
        }

        if ($application->lease) {
            return redirect()
                ->route('leases.show', $application->lease)
                ->with('info', 'Lease ya application hii tayari ipo.');
        }

        if ($application->property->status !== 'rented') {
            return redirect()
                ->route('applications.show', $application)
                ->with('error', 'Property lazima iwe rented kabla ya kuunda lease.');
        }

        $activeLease = Lease::where('property_id', $application->property_id)
            ->where('status', 'active')
            ->first();

        if ($activeLease) {
            return redirect()
                ->route('leases.show', $activeLease)
                ->with('info', 'Property hii tayari ina active lease.');
        }

        return view('leases.create', compact('application', 'user'));
    }

    public function store(Request $request, RentalApplication $application): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->hasPermission('manage_applications'), 403);

        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:0.01'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'terms' => ['nullable', 'string', 'max:10000'],
        ]);

        $lease = DB::transaction(function () use ($application, $user, $validated): Lease {
            $application = RentalApplication::query()
                ->with(['property', 'lease'])
                ->lockForUpdate()
                ->findOrFail($application->id);

            $property = Property::query()
                ->lockForUpdate()
                ->findOrFail($application->property_id);

            $this->authorizeManage($user, $property);

            abort_unless(
                $application->status === 'approved',
                422,
                'Application lazima iwe approved.'
            );

            abort_if(
                $application->lease()->exists(),
                422,
                'Application hii tayari ina lease.'
            );

            abort_unless(
                $property->status === 'rented',
                422,
                'Property lazima iwe rented.'
            );

            abort_if(
                Lease::where('property_id', $property->id)
                    ->where('status', 'active')
                    ->exists(),
                422,
                'Property hii tayari ina active lease.'
            );

            return Lease::create([
                'application_id' => $application->id,
                'property_id' => (string) $property->id,
                'tenant_id' => $application->tenant_id,
                'lease_number' => $this->generateLeaseNumber(),
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'monthly_rent' => $validated['monthly_rent'],
                'security_deposit' => $validated['security_deposit'] ?? 0,
                'terms' => $validated['terms'] ?? null,
                'status' => 'active',
            ]);
        });

        // Send SMS/notification to tenant informing them a lease was created
        try {
            app(ApplicationAlertService::class)->leaseCreated($lease->load(['tenant', 'property']));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Lease created SMS failed: ' . $e->getMessage());
        }

        return redirect()
            ->route('leases.show', $lease)
            ->with('success', 'Mkataba umeundwa kikamilifu. Mpangaji amepata ujumbe wa SMS.');
    }

    public function renew(Request $request, Lease $lease): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->hasPermission('manage_applications'), 403);

        $lease->load('property');
        $this->authorizeManage($user, $lease->property);
        $lease->refreshStatus();

        if ($lease->status !== 'active') {
            return back()->with('error', 'Lease hii haiwezi ku-renew kwa sababu si active.');
        }

        $validated = $request->validate([
            'new_end_date' => [
                'required',
                'date',
                'after:' . $lease->end_date->format('Y-m-d'),
            ],
        ]);

        $lease->update(['end_date' => $validated['new_end_date']]);

        return back()->with('success', 'Lease imeongezwa muda kikamilifu.');
    }

    public function terminate(Request $request, Lease $lease): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->hasPermission('manage_applications'), 403);

        $lease->load('property');
        $this->authorizeManage($user, $lease->property);
        $lease->refreshStatus();

        if ($lease->status !== 'active') {
            return back()->with('error', 'Lease hii si active.');
        }

        $validated = $request->validate([
            'termination_reason' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($lease, $validated): void {
            $lease->update([
                'status' => 'terminated',
                'terminated_at' => now(),
                'termination_reason' => $validated['termination_reason'],
            ]);

            $lease->property()->update(['status' => 'available']);
        });

        return back()->with(
            'success',
            'Lease ime-terminate na property imewekwa available.'
        );
    }

    private function generateLeaseNumber(): string
    {
        do {
            $number = 'PN-' . now()->format('Ym') . '-' . strtoupper(Str::random(6));
        } while (Lease::where('lease_number', $number)->exists());

        return $number;
    }

    private function generateContractInvoiceNumber(): string
    {
        do {
            $number = 'CNT-'.now()->format('Ym').'-'.strtoupper(Str::random(6));
        } while (RentInvoice::where('invoice_number', $number)->exists());

        return $number;
    }

    private function authorizeView($user, Lease $lease): void
    {
        if ($user->hasRole('tenant')) {
            abort_unless((int) $lease->tenant_id === (int) $user->id, 403);
            return;
        }

        if ($user->hasRole('owner')) {
            abort_unless(
                $lease->property &&
                (int) $lease->property->owner_id === (int) $user->id,
                403
            );
            return;
        }

        abort_unless(
            $user->hasAnyRole(['admin', 'property_manager', 'agent']),
            403
        );
    }

    private function authorizeManage($user, ?Property $property): void
    {
        abort_unless($property, 404);

        if ($user->hasRole('owner')) {
            abort_unless(
                (int) $property->owner_id === (int) $user->id,
                403
            );
            return;
        }

        abort_unless(
            $user->hasAnyRole(['admin', 'property_manager']),
            403
        );
    }
}

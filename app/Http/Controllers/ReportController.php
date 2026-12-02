<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : now()->startOfMonth();

        $to = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : now()->endOfDay();


        /*
        |--------------------------------------------------------------------------
        | PROPERTY STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalProperties = Property::count();

        $availableProperties = Property::where(
            'status',
            'available'
        )->count();

        $rentedProperties = Property::where(
            'status',
            'rented'
        )->count();

        $otherProperties = Property::whereNotIn(
            'status',
            ['available', 'rented']
        )->count();


        /*
        |--------------------------------------------------------------------------
        | APPLICATION STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalApplications = RentalApplication::count();

        $pendingApplications = RentalApplication::where(
            'status',
            'pending'
        )->count();

        $approvedApplications = RentalApplication::where(
            'status',
            'approved'
        )->count();

        $rejectedApplications = RentalApplication::where(
            'status',
            'rejected'
        )->count();

        $cancelledApplications = RentalApplication::where(
            'status',
            'cancelled'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | LEASE STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalLeases = Lease::count();

        $activeLeases = Lease::where(
            'status',
            'active'
        )->count();

        $expiredLeases = Lease::where(
            'status',
            'expired'
        )->count();

        $terminatedLeases = Lease::where(
            'status',
            'terminated'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | PAYMENT STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalPayments = Payment::whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )->count();

        $paidPayments = Payment::where(
            'status',
            'paid'
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->count();

        $pendingPayments = Payment::where(
            'status',
            'pending'
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->count();

        $failedPayments = Payment::where(
            'status',
            'failed'
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->count();

        $reversedPayments = Payment::where(
            'status',
            'reversed'
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->count();


        /*
        |--------------------------------------------------------------------------
        | REVENUE
        |--------------------------------------------------------------------------
        */

        $totalRevenue = Payment::where(
            'status',
            'paid'
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->sum('amount');


        $pendingRevenue = Payment::where(
            'status',
            'pending'
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->sum('amount');


        $failedRevenue = Payment::where(
            'status',
            'failed'
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->sum('amount');


        /*
        |--------------------------------------------------------------------------
        | PAYMENT METHODS
        |--------------------------------------------------------------------------
        */

        $paymentMethods = Payment::select(
            'payment_method',
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(amount) as amount')
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->groupBy('payment_method')
        ->orderByDesc('total')
        ->get();


        /*
        |--------------------------------------------------------------------------
        | APPLICATION STATUS REPORT
        |--------------------------------------------------------------------------
        */

        $applicationStatuses = RentalApplication::select(
            'status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('status')
        ->orderByDesc('total')
        ->get();


        /*
        |--------------------------------------------------------------------------
        | PROPERTY TYPE REPORT
        |--------------------------------------------------------------------------
        */

        $propertyTypes = Property::select(
            'property_type',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('property_type')
        ->orderByDesc('total')
        ->get();


        /*
        |--------------------------------------------------------------------------
        | MONTHLY REVENUE
        |--------------------------------------------------------------------------
        */

        $monthlyRevenue = Payment::select(
            DB::raw("strftime('%Y-%m', payment_date) as month"),
            DB::raw('SUM(amount) as total')
        )
        ->where(
            'status',
            'paid'
        )
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->groupBy('month')
        ->orderBy('month')
        ->get();


        /*
        |--------------------------------------------------------------------------
        | RENT INVOICE / BILLING STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalRentInvoices = RentInvoice::count();

        $unpaidRentInvoices = RentInvoice::where(
            'status',
            'unpaid'
        )->count();

        $partiallyPaidRentInvoices = RentInvoice::where(
            'status',
            'partially_paid'
        )->count();

        $paidRentInvoices = RentInvoice::where(
            'status',
            'paid'
        )->count();

        $overdueRentInvoices = RentInvoice::where(
            'status',
            'overdue'
        )->count();

        $totalOutstandingRent = RentInvoice::whereIn(
            'status',
            ['unpaid', 'partially_paid', 'overdue']
        )->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as outstanding')
            ->value('outstanding');


        /*
        |--------------------------------------------------------------------------
        | RECENT PAYMENTS
        |--------------------------------------------------------------------------
        */

        $recentPayments = Payment::with([
            'tenant',
            'lease.property',
        ])
        ->whereBetween(
            'payment_date',
            [$from->toDateString(), $to->toDateString()]
        )
        ->latest('payment_date')
        ->limit(10)
        ->get();


        /*
        |--------------------------------------------------------------------------
        | RECENT APPLICATIONS
        |--------------------------------------------------------------------------
        */

        $recentApplications = RentalApplication::with([
            'property',
            'tenant',
        ])
        ->latest()
        ->limit(10)
        ->get();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('reports.index', compact(
            'from',
            'to',

            'totalProperties',
            'availableProperties',
            'rentedProperties',
            'otherProperties',

            'totalApplications',
            'pendingApplications',
            'approvedApplications',
            'rejectedApplications',
            'cancelledApplications',

            'totalLeases',
            'activeLeases',
            'expiredLeases',
            'terminatedLeases',

            'totalPayments',
            'paidPayments',
            'pendingPayments',
            'failedPayments',
            'reversedPayments',

            'totalRevenue',
            'pendingRevenue',
            'failedRevenue',

            'paymentMethods',
            'applicationStatuses',
            'propertyTypes',
            'monthlyRevenue',

            'totalRentInvoices',
            'unpaidRentInvoices',
            'partiallyPaidRentInvoices',
            'paidRentInvoices',
            'overdueRentInvoices',
            'totalOutstandingRent',

            'recentPayments',
            'recentApplications'
        ));
    }
    public function properties(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:available,rented,sold'],
            'property_type' => ['nullable', 'string', 'max:50'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Property::with('owner')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $properties = $query->paginate(25)->withQueryString();

        return view('reports.properties', compact('properties'));
    }

    public function applications(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:pending,approved,rejected,cancelled'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = RentalApplication::with(['tenant', 'property'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $applications = $query->paginate(25)->withQueryString();

        return view('reports.applications', compact('applications'));
    }

    public function leases(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:active,expired,terminated'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Lease::with(['tenant', 'property'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from')) {
            $query->whereDate('start_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('start_date', '<=', $request->to);
        }

        $leases = $query->paginate(25)->withQueryString();

        return view('reports.leases', compact('leases'));
    }

    public function payments(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:pending,paid,failed,reversed'],
            'payment_for' => ['nullable', 'in:rent,security_deposit,late_fee,other'],
            'payment_method' => ['nullable', 'in:cash,bank,mobile_money,card,other'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Payment::with(['tenant', 'lease.property'])
            ->latest('payment_date');

        foreach (['status', 'payment_for', 'payment_method'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }

        if ($request->filled('from')) {
            $query->whereDate('payment_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('payment_date', '<=', $request->to);
        }

        $payments = $query->paginate(25)->withQueryString();

        return view('reports.payments', compact('payments'));
    }

    public function exportPayments(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:pending,paid,failed,reversed'],
            'payment_for' => ['nullable', 'in:rent,security_deposit,late_fee,other'],
            'payment_method' => ['nullable', 'in:cash,bank,mobile_money,card,other'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Payment::with(['tenant', 'lease.property'])
            ->latest('payment_date');

        foreach (['status', 'payment_for', 'payment_method'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }

        if ($request->filled('from')) {
            $query->whereDate('payment_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('payment_date', '<=', $request->to);
        }

        $payments = $query->get();

        return response()->streamDownload(function () use ($payments) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Receipt Number',
                'Date',
                'Tenant',
                'Property',
                'Amount',
                'Payment For',
                'Method',
                'Reference',
                'Status',
            ]);

            foreach ($payments as $payment) {
                fputcsv($handle, [
                    $payment->id,
                    $payment->receipt_number,
                    optional($payment->payment_date)->format('Y-m-d'),
                    $payment->tenant?->name,
                    $payment->lease?->property?->title,
                    $payment->amount,
                    $payment->payment_for,
                    $payment->payment_method,
                    $payment->transaction_reference,
                    $payment->status,
                ]);
            }

            fclose($handle);
        }, 'panganyumba-payments-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }


}
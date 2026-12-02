<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $users = User::count();
        $properties = Property::count();
        $applications = RentalApplication::count();
        $leases = Lease::count();
        $payments = Payment::count();

        $activeUsers = User::query()
            ->where('is_active', true)
            ->count();

        $availableProperties = Property::query()
            ->where('status', 'available')
            ->count();

        $rentedProperties = Property::query()
            ->where('status', 'rented')
            ->count();

        $pendingApplications = RentalApplication::query()
            ->where('status', 'pending')
            ->count();

        $activeLeases = Lease::query()
            ->where('status', 'active')
            ->count();

        $paidAmount = Payment::query()
            ->where('status', 'paid')
            ->sum('amount');

        $pendingPayments = Payment::query()
            ->where('status', 'pending')
            ->sum('amount');

        $recentUsers = User::query()
            ->with('roles')
            ->latest()
            ->limit(8)
            ->get();

        $recentAuditLogs = AuditLog::query()
            ->with('user')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'users',
            'activeUsers',
            'properties',
            'availableProperties',
            'rentedProperties',
            'applications',
            'pendingApplications',
            'leases',
            'activeLeases',
            'payments',
            'paidAmount',
            'pendingPayments',
            'recentUsers',
            'recentAuditLogs'
        ));
    }

    public function users(Request $request): View
    {
        $query = User::query()
            ->with('roles');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->input('role'));
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->input('status') === 'active'
            );
        }

        $users = $query
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $roles = Role::query()
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact(
            'users',
            'roles'
        ));
    }

    public function properties(Request $request): View
    {
        $query = Property::query()
            ->with('owner');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('property_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        $properties = $query
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view(
            'admin.properties.index',
            compact('properties')
        );
    }

    public function applications(Request $request): View
    {
        $query = RentalApplication::query()
            ->with(['property', 'tenant']);

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->whereHas('tenant', function ($tenant) use ($search) {
                    $tenant
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });

                $q->orWhereHas('property', function ($property) use ($search) {
                    $property
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            });
        }

        $applications = $query
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view(
            'admin.applications.index',
            compact('applications')
        );
    }

    public function leases(Request $request): View
    {
        $query = Lease::query()
            ->with(['tenant', 'property']);

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('lease_number', 'like', "%{$search}%")
                    ->orWhereHas('tenant', function ($tenant) use ($search) {
                        $tenant->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('property', function ($property) use ($search) {
                        $property->where(
                            'title',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        $leases = $query
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view(
            'admin.leases.index',
            compact('leases')
        );
    }

    public function payments(Request $request): View
    {
        $query = Payment::query()
            ->with(['tenant', 'lease.property']);

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        if ($request->filled('payment_for')) {
            $query->where(
                'payment_for',
                $request->input('payment_for')
            );
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where(
                    'transaction_reference',
                    'like',
                    "%{$search}%"
                )
                    ->orWhereHas('tenant', function ($tenant) use ($search) {
                        $tenant->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('lease.property', function ($property) use ($search) {
                        $property->where(
                            'title',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        $payments = $query
            ->latest('payment_date')
            ->paginate(25)
            ->withQueryString();

        return view(
            'admin.payments.index',
            compact('payments')
        );
    }

    public function auditLogs(Request $request): View
    {
        $query = AuditLog::query()
            ->with('user');

        if ($request->filled('module')) {
            $query->where(
                'module',
                $request->input('module')
            );
        }

        if ($request->filled('action')) {
            $query->where(
                'action',
                $request->input('action')
            );
        }

        if ($request->filled('from')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->input('from')
            );
        }

        if ($request->filled('to')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->input('to')
            );
        }

        $logs = $query
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view(
            'admin.audit-logs.index',
            compact('logs')
        );
    }
}
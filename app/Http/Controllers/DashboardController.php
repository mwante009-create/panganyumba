<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentInvoice;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Single unified dashboard endpoint.
     *
     * Loads role-specific stats but returns them all to the same
     * dashboard.blade.php view which uses @if($user->hasRole(...))
     * directives to show the right content.
     *
     * No more role-based redirects to separate dashboard files —
     * every authenticated user sees the same sidebar layout with
     * content tailored to their role.
     */
    public function index(): View
    {
        $user  = Auth::user();
        $roles = $user->roles()->get();

        // ── Stats common to all roles ─────────────────────────────
        $unreadNotifications = $user->notifications()
            ->whereNull('read_at')
            ->count();

        // ── Role-specific stats ───────────────────────────────────
        $stats = $this->buildStats($user);

        // ── Quick data for dashboard panels ──────────────────────
        $recentApplications = collect();
        $recentProperties   = collect();
        $pendingInvoices    = collect();
        $activeLeases       = collect();

        if ($user->hasRole('tenant')) {
            $recentApplications = RentalApplication::with(['property.primaryImage', 'property.owner'])
                ->where('tenant_id', $user->id)
                ->latest()->take(5)->get();

            $pendingInvoices = RentInvoice::with('lease.property')
                ->where('tenant_id', $user->id)
                ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
                ->latest()->take(3)->get();

            $activeLeases = Lease::with('property')
                ->where('tenant_id', $user->id)
                ->where('status', 'active')
                ->latest()->take(3)->get();
        }

        if ($user->hasRole('owner')) {
            $propertyIds = Property::where('owner_id', $user->id)->pluck('id');

            $recentApplications = RentalApplication::with(['property', 'tenant'])
                ->whereIn('property_id', $propertyIds)
                ->latest()->take(5)->get();

            $recentProperties = Property::with('primaryImage')
                ->where('owner_id', $user->id)
                ->latest()->take(5)->get();
        }

        if ($user->hasAnyRole(['admin', 'property_manager', 'agent'])) {
            $recentApplications = RentalApplication::with(['property', 'tenant'])
                ->where('status', 'pending')
                ->latest()->take(5)->get();

            $recentProperties = Property::with('primaryImage')
                ->where('status', 'available')
                ->latest()->take(5)->get();
        }

        return view('dashboard', compact(
            'user',
            'roles',
            'stats',
            'unreadNotifications',
            'recentApplications',
            'recentProperties',
            'pendingInvoices',
            'activeLeases'
        ));
    }

    // ─────────────────────────────────────────────────────────────
    //  Build stats per role
    // ─────────────────────────────────────────────────────────────

    private function buildStats(User $user): array
    {
        // TENANT stats
        if ($user->hasRole('tenant')) {
            return [
                'available_properties' => Property::where('status', 'available')->count(),
                'my_applications'      => RentalApplication::where('tenant_id', $user->id)->count(),
                'pending_applications' => RentalApplication::where('tenant_id', $user->id)->where('status', 'pending')->count(),
                'approved_applications'=> RentalApplication::where('tenant_id', $user->id)->where('status', 'approved')->count(),
                'active_leases'        => Lease::where('tenant_id', $user->id)->where('status', 'active')->count(),
                'pending_invoices'     => RentInvoice::where('tenant_id', $user->id)->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->count(),
            ];
        }

        // OWNER stats
        if ($user->hasRole('owner')) {
            $propertyIds = Property::where('owner_id', $user->id)->pluck('id');
            return [
                'total_properties'     => Property::where('owner_id', $user->id)->count(),
                'available_properties' => Property::where('owner_id', $user->id)->where('status', 'available')->count(),
                'rented_properties'    => Property::where('owner_id', $user->id)->where('status', 'rented')->count(),
                'pending_applications' => RentalApplication::whereIn('property_id', $propertyIds)->where('status', 'pending')->count(),
                'active_leases'        => Lease::whereIn('property_id', $propertyIds)->where('status', 'active')->count(),
                'monthly_income'       => Payment::whereHas('lease.property', fn($q) => $q->where('owner_id', $user->id))
                    ->where('status', 'paid')->where('payment_for', 'rent')
                    ->whereMonth('payment_date', now()->month)->sum('amount'),
            ];
        }

        // AGENT stats
        if ($user->hasRole('agent')) {
            return [
                'total_properties'     => Property::count(),
                'available_properties' => Property::where('status', 'available')->count(),
                'rented_properties'    => Property::where('status', 'rented')->count(),
                'total_applications'   => RentalApplication::count(),
                'pending_applications' => RentalApplication::where('status', 'pending')->count(),
            ];
        }

        // PROPERTY MANAGER stats
        if ($user->hasRole('property_manager')) {
            return [
                'total_properties'     => Property::count(),
                'available_properties' => Property::where('status', 'available')->count(),
                'rented_properties'    => Property::where('status', 'rented')->count(),
                'total_applications'   => RentalApplication::count(),
                'pending_applications' => RentalApplication::where('status', 'pending')->count(),
                'active_leases'        => Lease::where('status', 'active')->count(),
            ];
        }

        // ADMIN stats
        if ($user->hasRole('admin')) {
            return [
                'total_users'          => User::count(),
                'total_properties'     => Property::count(),
                'available_properties' => Property::where('status', 'available')->count(),
                'rented_properties'    => Property::where('status', 'rented')->count(),
                'total_applications'   => RentalApplication::count(),
                'pending_applications' => RentalApplication::where('status', 'pending')->count(),
                'active_leases'        => Lease::where('status', 'active')->count(),
                'monthly_revenue'      => Payment::where('status', 'paid')
                    ->whereMonth('payment_date', now()->month)->sum('amount'),
            ];
        }

        // Default
        return [
            'available_properties' => Property::where('status', 'available')->count(),
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\RentalApplication;
use App\Services\ApplicationAlertService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RentalApplicationController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if ($user->hasRole('tenant')) {
            $applications = RentalApplication::with([
                'property.owner',
                'lease',
            ])
                ->where('tenant_id', $user->id)
                ->latest()
                ->paginate(10);
        } elseif ($user->hasRole('owner')) {
            $applications = RentalApplication::with([
                'property.owner',
                'tenant',
                'lease',
            ])
                ->whereHas('property', function ($query) use ($user) {
                    $query->where('owner_id', $user->id);
                })
                ->latest()
                ->paginate(10);
        } elseif ($user->hasAnyRole([
            'admin',
            'property_manager',
            'agent',
        ])) {
            $applications = RentalApplication::with([
                'property.owner',
                'tenant',
                'lease',
            ])
                ->latest()
                ->paginate(10);
        } else {
            abort(403);
        }

        $view = $user->hasRole('tenant')
            ? 'applications.tenant.index'
            : 'applications.owner.index';

        return view($view, compact('applications', 'user'));
    }

    public function show(RentalApplication $application): View
    {
        $user = Auth::user();

        $application->load([
            'property.owner',
            'tenant',
            'reviewer',
            'lease',
        ]);

        $this->authorizeView($user, $application);

        return view('applications.show', compact('application', 'user'));
    }

    public function create(Property $property): View
    {
        $user = Auth::user();

        abort_unless($user->hasRole('tenant'), 403);

        if ($property->status !== 'available') {
            abort(422, 'Property hii haipatikani kwa sasa.');
        }

        if ((int) $property->owner_id === (int) $user->id) {
            abort(403, 'Huwezi kuomba property yako mwenyewe.');
        }

        $existing = RentalApplication::where('property_id', $property->id)
            ->where('tenant_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return redirect()
                ->route('applications.show', $existing)
                ->with('info', 'Tayari una application kwenye property hii.');
        }

        return view('applications.create', compact('property', 'user'));
    }

    public function store(Request $request, Property $property, ApplicationAlertService $alerts): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($user->hasRole('tenant'), 403);

        if ($property->status !== 'available') {
            return back()->with('error', 'Samahani, property hii haipatikani kwa sasa.');
        }

        if ((int) $property->owner_id === (int) $user->id) {
            return back()->with('error', 'Huwezi kuomba property yako mwenyewe.');
        }

        $validated = $request->validate([
            'confirmation' => ['required', 'accepted'],
            'message' => ['nullable', 'string', 'max:5000'],
        ], [
            'confirmation.required' => 'Tafadhali thibitisha application yako.',
            'confirmation.accepted' => 'Lazima ukubali kutuma application.',
        ]);

        $existing = RentalApplication::where('property_id', $property->id)
            ->where('tenant_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return redirect()
                ->route('applications.show', $existing)
                ->with('info', 'Tayari una application kwenye property hii.');
        }

        $application = RentalApplication::create([
            'property_id' => $property->id,
            'tenant_id' => $user->id,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        $application->load(['property.owner', 'tenant']);
        $alerts->applicationReceived($application, $application->property->owner);

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Application yako imetumwa kikamilifu.');
    }

    public function approve(Request $request, RentalApplication $application, ApplicationAlertService $alerts): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        abort_unless($user->hasPermission('manage_applications'), 403);

        DB::transaction(function () use ($application, $user): void {
            $application = RentalApplication::query()
                ->with('property')
                ->lockForUpdate()
                ->findOrFail($application->id);

            $property = Property::query()
                ->lockForUpdate()
                ->findOrFail($application->property_id);

            $this->authorizeManage($user, $property);

            abort_unless(
                $application->status === 'pending',
                422,
                'Application hii haiwezi ku-approve kwa sasa.'
            );

            abort_unless(
                $property->status === 'available',
                422,
                'Property hii haipatikani tena.'
            );

            $application->update([
                'status' => 'approved',
                'reviewed_at' => now(),
                'reviewed_by' => $user->id,
                'review_notes' => $validated['review_notes'] ?? null,
            ]);

            RentalApplication::where('property_id', $property->id)
                ->where('id', '!=', $application->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'reviewed_at' => now(),
                    'reviewed_by' => $user->id,
                    'review_notes' => 'Property imepewa tenant mwingine.',
                ]);

            $property->update(['status' => 'rented']);
        });

        $application->refresh()->load(['property', 'tenant']);
        $alerts->applicationReviewed($application);

        return back()->with(
            'success',
            'Application imekubaliwa na property imewekwa rented.'
        );
    }

    public function reject(Request $request, RentalApplication $application, ApplicationAlertService $alerts): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($user->hasPermission('manage_applications'), 403);

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $application->load('property');
        $this->authorizeManage($user, $application->property);

        if ($application->status !== 'pending') {
            return back()->with('error', 'Application hii haiwezi ku-reject kwa sasa.');
        }

        $application->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => $user->id,
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        $application->refresh()->load(['property', 'tenant']);
        $alerts->applicationReviewed($application);

        return back()->with('success', 'Application imekataliwa.');
    }

    public function cancel(RentalApplication $application): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($user->hasRole('tenant'), 403);

        abort_unless(
            (int) $application->tenant_id === (int) $user->id,
            403
        );

        if ($application->status !== 'pending') {
            return back()->with(
                'error',
                'Application hii haiwezi kufutwa/cancelled kwa sasa.'
            );
        }

        $application->update([
            'status' => 'cancelled',
            'reviewed_at' => now(),
            'reviewed_by' => $user->id,
            'review_notes' => 'Cancelled by tenant.',
        ]);

        return back()->with('success', 'Application ime-cancelled.');
    }

    private function authorizeView($user, RentalApplication $application): void
    {
        if ($user->hasRole('tenant')) {
            abort_unless(
                (int) $application->tenant_id === (int) $user->id,
                403
            );
            return;
        }

        if ($user->hasRole('owner')) {
            abort_unless(
                $application->property &&
                (int) $application->property->owner_id === (int) $user->id,
                403
            );
            return;
        }

        abort_unless(
            $user->hasAnyRole(['admin', 'property_manager', 'agent']),
            403
        );
    }

    private function authorizeManage($user, Property $property): void
    {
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

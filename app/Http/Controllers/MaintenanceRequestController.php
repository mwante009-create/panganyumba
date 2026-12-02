<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = MaintenanceRequest::with(['lease.property', 'tenant']);

        if ($user->hasRole('tenant')) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->hasRole('owner')) {
            $query->whereHas('lease.property', fn ($q) => $q->where('owner_id', $user->id));
        } elseif (! $user->hasAnyRole(['admin', 'property_manager'])) {
            abort(403);
        }

        $requests = $query->latest()->paginate(15)->withQueryString();

        return view('maintenance.index', compact('requests'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->hasRole('tenant'), 403);

        $leases = Lease::with('property')
            ->where('tenant_id', $request->user()->id)
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('maintenance.create', compact('leases'));
    }

    public function store(Request $request, NotificationService $notifications): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->hasRole('tenant'), 403);

        $validated = $request->validate([
            'lease_id' => ['required', 'integer', Rule::exists('leases', 'id')->where('tenant_id', $user->id)->where('status', 'active')],
            'subject' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['required', Rule::in(['low', 'normal', 'urgent'])],
        ]);

        $maintenanceRequest = MaintenanceRequest::create([
            ...$validated,
            'tenant_id' => $user->id,
            'status' => 'open',
        ]);

        try {
            $owner = $maintenanceRequest->lease->property->owner;
            $notifications->send(
                $owner,
                'maintenance_request',
                'Ombi jipya la matengenezo',
                $user->name.' ameripoti: '.$maintenanceRequest->subject,
                $maintenanceRequest,
            );
        } catch (\Throwable $exception) {
            report($exception);
        }

        return redirect()->route('maintenance.show', $maintenanceRequest)
            ->with('success', 'Ombi lako la matengenezo limetumwa. Mmiliki atawasiliana nawe kupitia mfumo.');
    }

    public function show(Request $request, MaintenanceRequest $maintenanceRequest): View
    {
        $this->authorizeView($request, $maintenanceRequest);
        $maintenanceRequest->load(['lease.property', 'tenant']);

        return view('maintenance.show', compact('maintenanceRequest'));
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest, NotificationService $notifications): RedirectResponse
    {
        $this->authorizeManager($request, $maintenanceRequest);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['in_progress', 'resolved'])],
            'owner_response' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($maintenanceRequest, $validated): void {
            $record = MaintenanceRequest::query()->lockForUpdate()->findOrFail($maintenanceRequest->id);
            abort_unless(in_array($record->status, ['open', 'in_progress'], true), 422, 'Ombi hili tayari limefungwa.');

            $record->update([
                'status' => $validated['status'],
                'owner_response' => $validated['owner_response'] ?? $record->owner_response,
                'resolved_at' => $validated['status'] === 'resolved' ? now() : null,
            ]);
        });

        try {
            $fresh = $maintenanceRequest->fresh();
            $notifications->send(
                $fresh->tenant,
                'maintenance_updated',
                $validated['status'] === 'resolved' ? 'Tatizo la matengenezo limetatuliwa' : 'Ombi lako linafanyiwa kazi',
                $validated['owner_response'] ?: 'Hali ya ombi lako imebadilishwa: '.($validated['status'] === 'resolved' ? 'limetatuliwa' : 'linafanyiwa kazi').'.',
                $fresh,
            );
        } catch (\Throwable $exception) {
            report($exception);
        }

        return back()->with('success', 'Taarifa ya matengenezo imesasishwa.');
    }

    public function cancel(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        abort_unless((int) $maintenanceRequest->tenant_id === (int) $request->user()->id, 403);
        abort_unless($maintenanceRequest->status === 'open', 422, 'Ombi lililoanza kushughulikiwa haliwezi kufutwa hapa.');

        $maintenanceRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Ombi la matengenezo limefutwa.');
    }

    private function authorizeView(Request $request, MaintenanceRequest $record): void
    {
        $user = $request->user();
        $record->loadMissing('lease.property');
        $allowed = (int) $record->tenant_id === (int) $user->id
            || $user->hasAnyRole(['admin', 'property_manager'])
            || ($user->hasRole('owner') && (int) $record->lease?->property?->owner_id === (int) $user->id);

        abort_unless($allowed, 403);
    }

    private function authorizeManager(Request $request, MaintenanceRequest $record): void
    {
        $user = $request->user();
        $record->loadMissing('lease.property');
        $allowed = $user->hasAnyRole(['admin', 'property_manager'])
            || ($user->hasRole('owner') && (int) $record->lease?->property?->owner_id === (int) $user->id);

        abort_unless($allowed, 403);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\RentalApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LeaseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Lease::with([
            'property',
            'tenant:id,name,email,phone',
            'application',
            'payments',
        ]);

        if ($user->hasRole('tenant')) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->hasRole('owner')) {
            $query->whereHas('property', function ($q) use ($user) {
                $q->where('owner_id', $user->id);
            });
        } elseif (! $user->hasAnyRole(['admin', 'property_manager'])) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view leases.',
            ], 403);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json([
            'success' => true,
            'data' => $query->latest()->paginate(15),
        ]);
    }

    public function show(
        Request $request,
        Lease $lease
    ): JsonResponse {
        $user = $request->user();

        $allowed =
            $lease->tenant_id === $user->id ||
            $user->hasRole(['admin', 'property_manager']) ||
            (
                $user->hasRole('owner') &&
                $lease->property &&
                $lease->property->owner_id === $user->id
            );

        if (! $allowed) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this lease.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'lease' => $lease->load([
                'property',
                'tenant',
                'application',
                'payments',
            ]),
        ]);
    }

    public function store(
        Request $request,
        RentalApplication $application
    ): JsonResponse {
        $user = $request->user();

        if (! $user->hasPermission('manage_applications')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create leases.',
            ], 403);
        }

        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'terms' => ['nullable', 'string'],
        ]);

        $lease = DB::transaction(function () use (
            $application,
            $validated,
            $user
        ) {
            $application = RentalApplication::lockForUpdate()
                ->findOrFail($application->id);

            if ($application->status !== 'approved') {
                abort(422, 'Only approved applications can create leases.');
            }

            if (Lease::where('application_id', $application->id)->exists()) {
                abort(422, 'A lease already exists for this application.');
            }

            $property = $application->property;

            if (! $property) {
                abort(404, 'Property not found.');
            }

            $canManage =
                $user->hasRole(['admin', 'property_manager']) ||
                (
                    $user->hasRole('owner') &&
                    $property->owner_id === $user->id
                );

            if (! $canManage) {
                abort(403, 'You are not authorized to create this lease.');
            }

            if (
                Lease::where('property_id', $property->id)
                    ->where('status', 'active')
                    ->exists()
            ) {
                abort(422, 'Property already has an active lease.');
            }

            return Lease::create([
                'lease_number' => 'PN-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5)),
                'application_id' => $application->id,
                'property_id' => $property->id,
                'tenant_id' => $application->tenant_id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'monthly_rent' => $validated['monthly_rent'],
                'security_deposit' => $validated['security_deposit'] ?? 0,
                'terms' => $validated['terms'] ?? null,
                'status' => 'active',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Lease created successfully.',
            'lease' => $lease->load([
                'property',
                'tenant',
                'application',
            ]),
        ], 201);
    }

    public function terminate(
        Request $request,
        Lease $lease
    ): JsonResponse {
        $user = $request->user();

        if (! $user->hasPermission('manage_applications')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to terminate leases.',
            ], 403);
        }

        $property = $lease->property;

        $canManage =
            $user->hasRole(['admin', 'property_manager']) ||
            (
                $user->hasRole('owner') &&
                $property &&
                $property->owner_id === $user->id
            );

        if (! $canManage) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to terminate this lease.',
            ], 403);
        }

        if ($lease->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Only active leases can be terminated.',
            ], 422);
        }

        $validated = $request->validate([
            'termination_reason' => ['required', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($lease, $validated) {
            $lease->update([
                'status' => 'terminated',
                'terminated_at' => now(),
                'termination_reason' => $validated['termination_reason'],
            ]);

            if ($lease->property) {
                $lease->property->update([
                    'status' => 'available',
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Lease terminated successfully.',
            'lease' => $lease->fresh()->load('property'),
        ]);
    }
}

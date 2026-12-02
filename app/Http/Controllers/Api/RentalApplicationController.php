<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\RentalApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalApplicationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = RentalApplication::with([
            'property',
            'tenant:id,name,email,phone',
            'reviewer:id,name',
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
                'message' => 'You are not authorized to view applications.',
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

    public function store(
        Request $request,
        Property $property
    ): JsonResponse {
        $user = $request->user();

        if (! $user->hasRole('tenant')) {
            return response()->json([
                'success' => false,
                'message' => 'Only tenants can apply for properties.',
            ], 403);
        }

        if ($property->owner_id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot apply for your own property.',
            ], 422);
        }

        if ($property->status !== 'available') {
            return response()->json([
                'success' => false,
                'message' => 'This property is not available.',
            ], 422);
        }

        $exists = RentalApplication::where('property_id', $property->id)
            ->where('tenant_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an active application for this property.',
            ], 422);
        }

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $application = RentalApplication::create([
            'property_id' => $property->id,
            'tenant_id' => $user->id,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rental application submitted successfully.',
            'application' => $application->load([
                'property',
                'tenant',
            ]),
        ], 201);
    }

    public function show(
        Request $request,
        RentalApplication $application
    ): JsonResponse {
        $user = $request->user();

        $allowed = false;

        if ($application->tenant_id === $user->id) {
            $allowed = true;
        }

        if (
            $application->property &&
            $application->property->owner_id === $user->id
        ) {
            $allowed = true;
        }

        if ($user->hasRole(['admin', 'property_manager'])) {
            $allowed = true;
        }

        if (! $allowed) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this application.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'application' => $application->load([
                'property',
                'tenant',
                'reviewer',
            ]),
        ]);
    }

    public function approve(
        Request $request,
        RentalApplication $application
    ): JsonResponse {
        $user = $request->user();

        if (! $user->hasPermission('manage_applications')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to manage applications.',
            ], 403);
        }

        $result = DB::transaction(function () use (
            $application,
            $user
        ) {
            $application = RentalApplication::lockForUpdate()
                ->findOrFail($application->id);

            $property = Property::lockForUpdate()
                ->findOrFail($application->property_id);

            if ($application->status !== 'pending') {
                abort(422, 'Only pending applications can be approved.');
            }

            if ($property->status !== 'available') {
                abort(422, 'Property is no longer available.');
            }

            $canManage =
                $user->hasRole(['admin', 'property_manager']) ||
                (
                    $user->hasRole('owner') &&
                    $property->owner_id === $user->id
                );

            if (! $canManage) {
                abort(403, 'You are not authorized to approve this application.');
            }

            RentalApplication::where('property_id', $property->id)
                ->where('id', '!=', $application->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'reviewed_at' => now(),
                    'reviewed_by' => $user->id,
                    'review_notes' => 'Another application was approved.',
                ]);

            $application->update([
                'status' => 'approved',
                'reviewed_at' => now(),
                'reviewed_by' => $user->id,
            ]);

            $property->update([
                'status' => 'rented',
            ]);

            return $application->fresh()->load([
                'property',
                'tenant',
                'reviewer',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Application approved successfully.',
            'application' => $result,
        ]);
    }

    public function reject(
        Request $request,
        RentalApplication $application
    ): JsonResponse {
        $user = $request->user();

        if (! $user->hasPermission('manage_applications')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to manage applications.',
            ], 403);
        }

        $property = $application->property;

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
                'message' => 'You are not authorized to reject this application.',
            ], 403);
        }

        if ($application->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending applications can be rejected.',
            ], 422);
        }

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $application->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => $user->id,
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Application rejected successfully.',
            'application' => $application->fresh()->load('reviewer'),
        ]);
    }

    public function cancel(
        Request $request,
        RentalApplication $application
    ): JsonResponse {
        if ($application->tenant_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only cancel your own application.',
            ], 403);
        }

        if ($application->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending applications can be cancelled.',
            ], 422);
        }

        $application->update([
            'status' => 'cancelled',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Application cancelled successfully.',
            'application' => $application->fresh(),
        ]);
    }
}

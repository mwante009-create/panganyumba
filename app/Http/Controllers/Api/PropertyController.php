<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'string', 'max:120'],
            'location' => ['sometimes', 'string', 'max:255'],
            'property_type' => ['sometimes', 'string', 'max:100'],
            'status' => ['sometimes', 'in:available,rented,unavailable,sold'],
            'min_price' => ['sometimes', 'numeric', 'min:0'],
            'max_price' => ['sometimes', 'numeric', 'min:0'],
            'sort' => ['sometimes', 'in:latest,oldest,price_low,price_high'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);
        $user = $request->user();
        $query = Property::with([
            'owner:id,name,email,phone',
            'images',
        ]);

        if (! $user->hasAnyRole(['admin', 'property_manager'])) {
            if ($user->hasRole('tenant')) {
                $query->where('status', 'available');
            } elseif ($user->hasRole('owner')) {
                $query->where(function ($scope) use ($user) {
                    $scope->where('status', 'available')
                        ->orWhere('owner_id', $user->id);
                });
            } elseif ($user->hasRole('agent')) {
                $query->where(function ($scope) use ($user) {
                    $scope->where('status', 'available')
                        ->orWhere('listed_by_id', $user->id);
                });
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to view properties.',
                ], 403);
            }
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (isset($filters['location'])) {
            $query->where(
                'location',
                'like',
                '%'.$filters['location'].'%'
            );
        }

        if (isset($filters['property_type'])) {
            $query->where(
                'property_type',
                $filters['property_type']
            );
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['min_price'])) {
            $query->where(
                'price',
                '>=',
                $filters['min_price']
            );
        }

        if (isset($filters['max_price'])) {
            $query->where(
                'price',
                '<=',
                $filters['max_price']
            );
        }

        $sort = $filters['sort'] ?? 'latest';

        match ($sort) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'oldest' => $query->oldest(),
            default => $query->latest(),
        };

        $properties = $query->paginate(
            (int) ($filters['per_page'] ?? 15)
        );

        return response()->json([
            'success' => true,
            'data' => $properties,
        ]);
    }

    public function show(Request $request, Property $property): JsonResponse
    {
        $user = $request->user();
        $canViewAll = $user->hasAnyRole(['admin', 'property_manager']);
        $canViewOwn = ($user->hasRole('owner') && (int) $property->owner_id === (int) $user->id)
            || ($user->hasRole('agent') && (int) $property->listed_by_id === (int) $user->id);
        abort_unless($canViewAll || $canViewOwn || $property->status === 'available', 404);

        $property->load([
            'owner:id,name,email,phone',
            'images',
            'primaryImage',
        ]);

        return response()->json([
            'success' => true,
            'property' => $property,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->user()->hasPermission('create_property')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create properties.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'owner_id' => ['nullable', 'integer', 'exists:users,id'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'property_type' => ['required', 'string', 'max:100'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'status' => [
                'nullable',
                'in:available,rented,unavailable',
            ],
        ]);

        $ownerId = $request->user()->id;

        if ($request->user()->hasAnyRole(['admin', 'property_manager', 'agent'])) {
            $ownerId = $validated['owner_id'] ?? null;

            abort_unless(
                $ownerId && User::query()
                    ->whereKey($ownerId)
                    ->where('is_active', true)
                    ->whereHas('roles', fn ($query) => $query->where('name', 'owner'))
                    ->exists(),
                422,
                'A valid active owner is required for this listing.'
            );
        }

        $property = Property::create([
            'owner_id' => $ownerId,
            'listed_by_id' => $request->user()->hasRole('agent') ? $request->user()->id : null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'],
            'price' => $validated['price'],
            'property_type' => $validated['property_type'],
            'bedrooms' => $validated['bedrooms'] ?? null,
            'bathrooms' => $validated['bathrooms'] ?? null,
            'status' => $validated['status'] ?? 'available',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property created successfully.',
            'property' => $property->load('owner'),
        ], 201);
    }

    public function update(
        Request $request,
        Property $property
    ): JsonResponse {
        $user = $request->user();

        if (
            ! $user->hasPermission('edit_property') &&
            ! $user->hasRole(['admin', 'property_manager'])
        ) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit properties.',
            ], 403);
        }

        if (
            ! $user->hasAnyRole(['admin', 'property_manager']) &&
            (int) $property->owner_id !== (int) $user->id &&
            (! $user->hasRole('agent') || (int) $property->listed_by_id !== (int) $user->id)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'You can only edit your own properties.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'location' => ['sometimes', 'required', 'string', 'max:255'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'property_type' => ['sometimes', 'required', 'string', 'max:100'],
            'bedrooms' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'bathrooms' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'status' => [
                'sometimes',
                'in:available,rented,unavailable',
            ],
        ]);

        $property->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Property updated successfully.',
            'property' => $property->fresh()->load('owner'),
        ]);
    }

    public function destroy(
        Request $request,
        Property $property
    ): JsonResponse {
        $user = $request->user();

        if (! $user->hasPermission('delete_property')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete properties.',
            ], 403);
        }

        if (
            ! $user->hasRole(['admin', 'property_manager']) &&
            $property->owner_id !== $user->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own properties.',
            ], 403);
        }

        if ($property->status === 'rented') {
            return response()->json([
                'success' => false,
                'message' => 'A rented property cannot be deleted.',
            ], 422);
        }

        $property->delete();

        return response()->json([
            'success' => true,
            'message' => 'Property deleted successfully.',
        ]);
    }

    public function mine(Request $request): JsonResponse
    {
        $properties = Property::with('images')
            ->when(
                $request->user()->hasRole('agent'),
                fn ($query) => $query->where('listed_by_id', $request->user()->id),
                fn ($query) => $query->where('owner_id', $request->user()->id)
            )
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $properties,
        ]);
    }
}

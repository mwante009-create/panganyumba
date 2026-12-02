<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    /**
     * Show available listings to visitors without requiring login.
     */
    public function publicIndex(Request $request)
    {
        $query = Property::query()
            ->with('primaryImage')
            ->where('status', 'available');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->input('category') === 'houses') {
            $query->whereIn('property_type', ['house', 'apartment', 'room']);
        }

        if ($request->input('category') === 'plots') {
            $query->where('property_type', 'plot');
        }

        $properties = $query->latest()->paginate(12)->withQueryString();

        return view('public-properties-index', compact('properties'));
    }

    /**
     * Let visitors view listing information, without exposing owner contacts.
     */
    public function publicShow(Property $property)
    {
        abort_unless($property->status === 'available', 404);

        $property->load('images', 'primaryImage');

        return view('public-properties-show', compact('property'));
    }

    /**
     * Display properties with search and filters.
     */
    public function index(Request $request)
    {
        $query = Property::query()
            ->with('owner');

        // A property owner must only manage their own listings. Tenants use
        // the public marketplace, while managers/admins retain full access.
        if (Auth::user()->hasRole('owner')) {
            $query->where('owner_id', Auth::id());
        } elseif (Auth::user()->hasRole('agent')) {
            $query->where('listed_by_id', Auth::id());
        }

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Property Type
        |--------------------------------------------------------------------------
        */

        if ($request->filled('property_type')) {
            $query->where(
                'property_type',
                $request->input('property_type')
            );
        }

        if ($request->boolean('mine')) {
            $query->where('owner_id', Auth::id());
        }

        /*
        |--------------------------------------------------------------------------
        | Minimum Price
        |--------------------------------------------------------------------------
        */

        if ($request->filled('min_price')) {
            $query->where(
                'price',
                '>=',
                $request->input('min_price')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Maximum Price
        |--------------------------------------------------------------------------
        */

        if ($request->filled('max_price')) {
            $query->where(
                'price',
                '<=',
                $request->input('max_price')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Bedrooms
        |--------------------------------------------------------------------------
        */

        if ($request->filled('bedrooms')) {
            $query->where(
                'bedrooms',
                '>=',
                $request->input('bedrooms')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Bathrooms
        |--------------------------------------------------------------------------
        */

        if ($request->filled('bathrooms')) {
            $query->where(
                'bathrooms',
                '>=',
                $request->input('bathrooms')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        switch ($request->input('sort')) {
            case 'oldest':
                $query->oldest();
                break;

            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'newest':
            default:
                $query->latest();
                break;
        }

        $properties = $query
            ->paginate(12)
            ->withQueryString();

        return view(
            'properties.index',
            compact('properties')
        );
    }

    /**
     * Show create property form.
     */
    public function create(Request $request)
    {
        $propertyType = $request->input('property_type');

        abort_unless(
            in_array($propertyType, [
                null,
                'house',
                'apartment',
                'room',
                'office',
                'shop',
                'plot',
            ], true),
            404
        );

        $owners = User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn ($query) => $query->where('name', 'owner'))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('properties.create', compact(
            'propertyType',
            'owners'
        ));
    }

    /**
     * Store a new property.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'owner_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'location' => [
                'required',
                'string',
                'max:255',
            ],
            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'property_type' => [
                'required',
                Rule::in([
                    'house',
                    'apartment',
                    'room',
                    'office',
                    'shop',
                    'plot',
                ]),
            ],

            'bedrooms' => [
                'nullable',
                'integer',
                'min:0',
                'max:50',
            ],

            'bathrooms' => [
                'nullable',
                'integer',
                'min:0',
                'max:50',
            ],

            'size_sqm' => [
                'nullable',
                'integer',
                'min:0',
                'max:1000000',
            ],

            'status' => [
                'required',
                Rule::in([
                    'available',
                    'rented',
                    'sold',
                ]),
            ],

            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'property_manager', 'agent'])) {
            $owner = User::query()
                ->where('id', $validated['owner_id'] ?? null)
                ->where('is_active', true)
                ->whereHas('roles', fn ($query) => $query->where('name', 'owner'))
                ->first();

            abort_unless($owner, 422, 'Owner aliyechaguliwa si active au hana role ya owner.');

            $validated['owner_id'] = $owner->id;
        } else {
            $validated['owner_id'] = $user->id;
        }

        if (! $user->hasRole('admin')) {
            $validated['status'] = 'available';
        }

        if ($user->hasRole('agent')) {
            $validated['listed_by_id'] = $user->id;
        }

        $images = $validated['images'] ?? [];
        unset($validated['images']);

        $property = Property::create($validated);

        foreach ($images as $index => $image) {
            $property->images()->create([
                'image_path' => $image->store('properties', 'public'),
                'is_primary' => $index === 0,
            ]);
        }

        return redirect()
            ->route('properties.index')
            ->with(
                'success',
                'Property imeongezwa kikamilifu.'
            );
    }

    /**
     * Display a single property.
     */
    public function show(Property $property)
    {
        $property->load('owner', 'images', 'primaryImage');

        return view(
            'properties.show',
            compact('property')
        );
    }

    /**
     * Show edit property form.
     */
    public function edit(Property $property)
    {
        $this->ensureOwner($property);

        $owners = User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn ($query) => $query->where('name', 'owner'))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view(
            'properties.edit',
            compact('property', 'owners')
        );
    }

    /**
     * Update a property.
     */
    public function update(
        Request $request,
        Property $property
    ) {
        $this->ensureOwner($property);

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'owner_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'location' => [
                'required',
                'string',
                'max:255',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'property_type' => [
                'required',
                Rule::in([
                    'house',
                    'apartment',
                    'room',
                    'office',
                    'shop',
                    'plot',
                ]),
            ],

            'bedrooms' => [
                'nullable',
                'integer',
                'min:0',
                'max:50',
            ],

            'bathrooms' => [
                'nullable',
                'integer',
                'min:0',
                'max:50',
            ],

            'size_sqm' => [
                'nullable',
                'integer',
                'min:0',
                'max:1000000',
            ],

            'status' => [
                'required',
                Rule::in([
                    'available',
                    'rented',
                    'sold',
                ]),
            ],
        ]);

        $user = Auth::user();

        if ($user->hasRole('admin') && ! empty($validated['owner_id'])) {
            $owner = User::query()
                ->where('id', $validated['owner_id'])
                ->where('is_active', true)
                ->whereHas('roles', fn ($query) => $query->where('name', 'owner'))
                ->first();

            abort_unless($owner, 422, 'Owner aliyechaguliwa si active au hana role ya owner.');

            $validated['owner_id'] = $owner->id;
        } else {
            unset($validated['owner_id']);
        }

        if (! $user->hasRole('admin')) {
            $validated['status'] = $property->status;
        }

        $property->update($validated);

        return redirect()
            ->route(
                'properties.show',
                $property
            )
            ->with(
                'success',
                'Property imebadilishwa kikamilifu.'
            );
    }

    /**
     * Delete a property.
     */
    public function destroy(Property $property)
    {
        $this->ensureOwner($property);

        $property->load('images');

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return redirect()
            ->route('properties.index')
            ->with(
                'success',
                'Property imefutwa kikamilifu.'
            );
    }

    /**
     * Ensure authenticated user owns the property.
     */
    private function ensureOwner(Property $property): void
    {
        $user = Auth::user();

        if (! $user) {
            abort(401);
        }

        if ($user->hasAnyRole(['admin', 'property_manager'])) {
            return;
        }

        if ($user->hasRole('agent') && (int) $property->listed_by_id === (int) $user->id) {
            return;
        }

        if (
            $user->hasRole('owner') &&
            (int) $property->owner_id === (int) $user->id
        ) {
            return;
        }

        abort(403, 'Huna ruhusa ya kusimamia property hii.');
    }
}

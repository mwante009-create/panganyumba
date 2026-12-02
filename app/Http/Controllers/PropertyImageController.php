<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PropertyImageController extends Controller
{
    public function store(
        Request $request,
        Property $property
    ): RedirectResponse {
        $this->ensureOwner($property);

        $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $isFirstImage = ! $property->images()->exists();

        $path = $request->file('image')->store(
            'properties',
            'public'
        );

        $property->images()->create([
            'image_path' => $path,
            'is_primary' => $isFirstImage,
        ]);

        return back()->with(
            'success',
            'Picha imeongezwa kwenye property.'
        );
    }

    public function setPrimary(
        Property $property,
        PropertyImage $image
    ): RedirectResponse {
        $this->ensureOwner($property);

        $this->ensureImageBelongsToProperty(
            $property,
            $image
        );

        $property->images()->update([
            'is_primary' => false,
        ]);

        $image->update([
            'is_primary' => true,
        ]);

        return back()->with(
            'success',
            'Picha kuu ya property imebadilishwa.'
        );
    }

    public function destroy(
        Property $property,
        PropertyImage $image
    ): RedirectResponse {
        $this->ensureOwner($property);

        $this->ensureImageBelongsToProperty(
            $property,
            $image
        );

        $wasPrimary = $image->is_primary;

        if (
            $image->image_path &&
            Storage::disk('public')->exists(
                $image->image_path
            )
        ) {
            Storage::disk('public')->delete(
                $image->image_path
            );
        }

        $image->delete();

        if ($wasPrimary) {
            $nextImage = $property->images()
                ->latest('id')
                ->first();

            if ($nextImage) {
                $nextImage->update([
                    'is_primary' => true,
                ]);
            }
        }

        return back()->with(
            'success',
            'Picha imefutwa.'
        );
    }

    private function ensureOwner(
        Property $property
    ): void {
        $user = Auth::user();

        abort_unless($user, 401);

        if ($user->hasAnyRole(['admin', 'property_manager'])) {
            return;
        }

        abort_unless(
            $user->hasRole('owner') &&
            (int) $property->owner_id === (int) $user->id,
            403
        );
    }

    private function ensureImageBelongsToProperty(
        Property $property,
        PropertyImage $image
    ): void {
        abort_unless(
            $image->property_id === $property->id,
            404
        );
    }
}
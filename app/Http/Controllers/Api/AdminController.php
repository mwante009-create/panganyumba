<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin access required.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'dashboard' => [
                'users' => [
                    'total' => User::count(),
                    'active' => User::where('is_active', true)->count(),
                    'inactive' => User::where('is_active', false)->count(),
                ],

                'properties' => [
                    'total' => Property::count(),
                    'available' => Property::where(
                        'status',
                        'available'
                    )->count(),
                    'rented' => Property::where(
                        'status',
                        'rented'
                    )->count(),
                ],

                'applications' => [
                    'total' => RentalApplication::count(),
                    'pending' => RentalApplication::where(
                        'status',
                        'pending'
                    )->count(),
                    'approved' => RentalApplication::where(
                        'status',
                        'approved'
                    )->count(),
                    'rejected' => RentalApplication::where(
                        'status',
                        'rejected'
                    )->count(),
                ],

                'leases' => [
                    'total' => Lease::count(),
                    'active' => Lease::where(
                        'status',
                        'active'
                    )->count(),
                    'expired' => Lease::where(
                        'status',
                        'expired'
                    )->count(),
                    'terminated' => Lease::where(
                        'status',
                        'terminated'
                    )->count(),
                ],

                'payments' => [
                    'total' => Payment::count(),
                    'paid' => Payment::where(
                        'status',
                        'paid'
                    )->count(),
                    'pending' => Payment::where(
                        'status',
                        'pending'
                    )->count(),
                    'paid_amount' => (float) Payment::where(
                        'status',
                        'paid'
                    )->sum('amount'),
                    'pending_amount' => (float) Payment::where(
                        'status',
                        'pending'
                    )->sum('amount'),
                ],
            ],
        ]);
    }
}
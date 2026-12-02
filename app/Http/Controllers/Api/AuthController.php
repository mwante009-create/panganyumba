<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request, SmsService $sms): JsonResponse
    {
        $email = $request->input('email');
        if (is_string($email)) {
            $request->merge(['email' => strtolower(trim($email))]);
        }
        $phone = $request->input('phone');
        if (is_string($phone) && trim($phone) !== '') {
            $request->merge(['phone' => $this->normaliseTanzanianPhone($phone)]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'regex:/^(\\+255|0)[67][0-9]{8}$/', 'unique:users,phone'],
            'role' => ['nullable', 'in:tenant,owner,agent'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $roleName = $validated['role'] ?? 'tenant';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'phone' => isset($validated['phone'])
                ? $this->normaliseTanzanianPhone($validated['phone'])
                : null,
            'is_active' => true,
        ]);

        $role = Role::where('name', $roleName)->first();

        if ($role) {
            $user->roles()->sync([$role->id]);
        }

        event(new Registered($user));

        if ($user->phone) {
            $sms->send(
                $user->phone,
                'PangaNyumba: Karibu '.$user->name.'. Akaunti yako imetengenezwa.'
            );
        }

        $token = $user->createToken(
            $validated['device_name'] ?? 'mobile'
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->userData($user),
        ], 201);
    }

    private function normaliseTanzanianPhone(string $phone): string
    {
        $phone = preg_replace('/\\s+/', '', trim($phone));

        return str_starts_with($phone, '0')
            ? '+255'.substr($phone, 1)
            : $phone;
    }

    public function login(Request $request): JsonResponse
    {
        $email = $request->input('email');
        if (is_string($email)) {
            $request->merge(['email' => strtolower(trim($email))]);
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::with('roles')
            ->where('email', $validated['email'])
            ->first();

        if (! $user || ! Hash::check(
            $validated['password'],
            $user->password
        )) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is inactive.',
            ], 403);
        }

        $token = $user->createToken(
            $validated['device_name'] ?? 'mobile'
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->userData($user),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('roles');

        return response()->json([
            'success' => true,
            'user' => $this->userData($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if ($token) {
            $token->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'All sessions have been logged out.',
        ]);
    }

    public function tokens(Request $request): JsonResponse
    {
        $tokens = $request->user()
            ->tokens()
            ->latest()
            ->get(['id', 'name', 'created_at', 'last_used_at']);

        return response()->json([
            'success' => true,
            'tokens' => $tokens,
        ]);
    }

    public function revokeToken(
        Request $request,
        int $token
    ): JsonResponse {
        $deleted = $request->user()
            ->tokens()
            ->where('id', $token)
            ->delete();

        if (! $deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Token not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Token revoked successfully.',
        ]);
    }

    private function userData(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'is_active' => $user->is_active,
            'roles' => $user->roles
                ->pluck('name')
                ->values(),
        ];
    }
}

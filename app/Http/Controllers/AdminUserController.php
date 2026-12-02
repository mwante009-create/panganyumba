<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', Rule::exists('roles', 'name')],
        ]);

        $role = Role::where('name', $validated['role'])->firstOrFail();

        $user = DB::transaction(function () use ($validated, $role) {
            $user = User::create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);

            $user->roles()->sync([$role->id]);

            AuditLog::create([
                'user_id' => request()->user()->id,
                'action' => 'created',
                'module' => 'users',
                'description' => 'Created user: ' . $user->email,
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'new_values' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $role->name,
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $user;
        });

        return back()->with(
            'success',
            'User ' . $user->name . ' ameundwa kikamilifu.'
        );
    }

    public function updateRole(
        Request $request,
        User $user
    ): RedirectResponse {
        $currentUser = $request->user();

        if ($currentUser->id === $user->id) {
            return back()->with(
                'error',
                'Huwezi kubadilisha role ya admin unayeitumia sasa.'
            );
        }

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::exists('roles', 'name')],
        ]);

        $role = Role::where('name', $validated['role'])->firstOrFail();

        $oldRoles = $user->roles->pluck('name')->values()->all();
        $isRemovingAdmin = in_array('admin', $oldRoles, true)
            && $role->name !== 'admin';

        if ($isRemovingAdmin && $this->activeAdminCount() <= 1) {
            return back()->with(
                'error',
                'Mfumo lazima ubaki na angalau admin mmoja active.'
            );
        }

        $user->roles()->sync([$role->id]);

        AuditLog::create([
            'user_id' => $currentUser->id,
            'action' => 'updated_role',
            'module' => 'users',
            'description' => 'Updated user role: ' . $user->email,
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'old_values' => ['roles' => $oldRoles],
            'new_values' => ['roles' => [$role->name]],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with(
            'success',
            'User role updated successfully.'
        );
    }

    public function toggleStatus(
        Request $request,
        User $user
    ): RedirectResponse {
        $currentUser = $request->user();

        if ($currentUser->id === $user->id) {
            return back()->with(
                'error',
                'Huwezi kuzima akaunti yako mwenyewe.'
            );
        }

        if (
            $user->hasRole('admin')
            && $user->is_active
            && $this->activeAdminCount() <= 1
        ) {
            return back()->with(
                'error',
                'Mfumo lazima ubaki na angalau admin mmoja active.'
            );
        }

        $oldStatus = (bool) $user->is_active;
        $user->update(['is_active' => ! $user->is_active]);

        AuditLog::create([
            'user_id' => $currentUser->id,
            'action' => 'toggled_status',
            'module' => 'users',
            'description' => 'Changed user status: ' . $user->email,
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'old_values' => ['is_active' => $oldStatus],
            'new_values' => ['is_active' => (bool) $user->is_active],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with(
            'success',
            'User status updated successfully.'
        );
    }

    public function destroy(
        Request $request,
        User $user
    ): RedirectResponse {
        $currentUser = $request->user();

        if ($currentUser->id === $user->id) {
            return back()->with(
                'error',
                'Huwezi kufuta akaunti unayoitumia sasa.'
            );
        }

        if ($user->hasRole('admin') && $this->activeAdminCount() <= 1) {
            return back()->with(
                'error',
                'Admin wa mwisho hawezi kufutwa.'
            );
        }

        if (
            $user->properties()->exists()
            || $user->rentalApplications()->exists()
            || $user->leases()->exists()
            || $user->payments()->exists()
        ) {
            return back()->with(
                'error',
                'User huyu ana records zinazohusiana na mfumo. Zima akaunti badala ya kuifuta.'
            );
        }

        $email = $user->email;

        DB::transaction(function () use ($request, $user, $email) {
            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'deleted',
                'module' => 'users',
                'description' => 'Deleted user: ' . $email,
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'old_values' => [
                    'email' => $email,
                    'name' => $user->name,
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $user->roles()->detach();
            $user->delete();
        });

        return back()->with(
            'success',
            'User deleted successfully.'
        );
    }

    private function activeAdminCount(): int
    {
        return User::where('is_active', true)
            ->whereHas('roles', fn ($query) => $query->where('name', 'admin'))
            ->count();
    }
}

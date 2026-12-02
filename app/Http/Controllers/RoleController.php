<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')
            ->withCount('users')
            ->orderBy('name')
            ->paginate(15);

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('name')->get();
        $role = new Role();

        return view('roles.create', compact('permissions', 'role'));
    }

    public function store(Request $request, AuditService $auditService)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:roles,name',
            ],
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'permissions' => [
                'nullable',
                'array',
            ],
            'permissions.*' => [
                'integer',
                'exists:permissions,id',
            ],
        ]);

        DB::transaction(function () use ($validated, $auditService) {

            $role = Role::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            $role->permissions()->sync(
                $validated['permissions'] ?? []
            );

            $auditService->log(
                'created',
                'roles',
                'Created role: ' . $role->name,
                $role,
                null,
                $role->toArray()
            );
        });

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $role->load('permissions');

        $permissions = Permission::orderBy('name')->get();

        return view('roles.edit', compact(
            'role',
            'permissions'
        ));
    }

    public function update(
        Request $request,
        Role $role,
        AuditService $auditService
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'permissions' => [
                'nullable',
                'array',
            ],
            'permissions.*' => [
                'integer',
                'exists:permissions,id',
            ],
        ]);

        $protectedRoles = [
            'admin',
            'tenant',
            'owner',
            'agent',
            'property_manager',
        ];

        if (
            in_array($role->name, $protectedRoles, true)
            && $validated['name'] !== $role->name
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'System roles cannot be renamed.',
                ]);
        }

        $oldValues = $role->toArray();

        DB::transaction(function () use (
            $validated,
            $role,
            $auditService,
            $oldValues
        ) {

            $role->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            $role->permissions()->sync(
                $validated['permissions'] ?? []
            );

            $auditService->log(
                'updated',
                'roles',
                'Updated role: ' . $role->name,
                $role,
                $oldValues,
                $role->fresh()->toArray()
            );
        });

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(
        Role $role,
        AuditService $auditService
    ) {
        $protectedRoles = [
            'admin',
            'tenant',
            'owner',
            'agent',
            'property_manager',
        ];

        if (in_array($role->name, $protectedRoles, true)) {
            return back()->with(
                'error',
                'System roles cannot be deleted.'
            );
        }

        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'Cannot delete a role that is assigned to users.'
            );
        }

        $oldValues = $role->toArray();

        DB::transaction(function () use (
            $role,
            $auditService,
            $oldValues
        ) {

            $role->permissions()->detach();

            $roleName = $role->name;

            $role->delete();

            $auditService->log(
                'deleted',
                'roles',
                'Deleted role: ' . $roleName,
                null,
                $oldValues,
                null
            );
        });

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
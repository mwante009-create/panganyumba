<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::withCount('roles')
            ->orderBy('name')
            ->paginate(20);

        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        return view('permissions.create');
    }

    public function store(
        Request $request,
        AuditService $auditService
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:permissions,name',
            ],
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $permission = Permission::create($validated);

        $auditService->log(
            'created',
            'permissions',
            'Created permission: ' . $permission->name,
            $permission,
            null,
            $permission->toArray()
        );

        return redirect()
            ->route('permissions.index')
            ->with(
                'success',
                'Permission created successfully.'
            );
    }

    public function edit(Permission $permission)
    {
        return view(
            'permissions.edit',
            compact('permission')
        );
    }

    public function update(
        Request $request,
        Permission $permission,
        AuditService $auditService
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('permissions', 'name')
                    ->ignore($permission->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $oldValues = $permission->toArray();

        $permission->update($validated);

        $auditService->log(
            'updated',
            'permissions',
            'Updated permission: ' . $permission->name,
            $permission,
            $oldValues,
            $permission->fresh()->toArray()
        );

        return redirect()
            ->route('permissions.index')
            ->with(
                'success',
                'Permission updated successfully.'
            );
    }

    public function destroy(
        Permission $permission,
        AuditService $auditService
    ) {
        if ($permission->roles()->exists()) {
            return back()->with(
                'error',
                'Cannot delete a permission assigned to roles.'
            );
        }

        $oldValues = $permission->toArray();
        $name = $permission->name;

        $permission->delete();

        $auditService->log(
            'deleted',
            'permissions',
            'Deleted permission: ' . $name,
            null,
            $oldValues,
            null
        );

        return redirect()
            ->route('permissions.index')
            ->with(
                'success',
                'Permission deleted successfully.'
            );
    }
}
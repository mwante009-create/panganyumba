<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'tenant' => [
                'view_properties',
                'create_application',
                'view_applications',
                'view_payments',
                'create_payment',
            ],
            'owner' => [
                'view_properties',
                'create_property',
                'edit_property',
                'delete_property',
                'manage_properties',
                'view_applications',
                'manage_applications',
                'view_payments',
                'create_payment',
                'manage_payments',
            ],
            'agent' => [
                'view_properties',
                'create_property',
                'edit_property',
                'manage_properties',
                'view_applications',
                'manage_clients',
                'view_payments',
            ],
            'property_manager' => [
                'view_properties',
                'create_property',
                'edit_property',
                'manage_properties',
                'view_applications',
                'manage_applications',
                'view_payments',
                'create_payment',
                'manage_payments',
            ],
            'admin' => null,
        ];

        foreach ($map as $roleName => $permissionNames) {
            $role = Role::where('name', $roleName)->firstOrFail();

            if ($roleName === 'admin') {
                $permissionIds = Permission::query()->pluck('id')->all();
            } else {
                $permissionIds = Permission::whereIn(
                    'name',
                    $permissionNames
                )->pluck('id')->all();
            }

            $role->permissions()->sync($permissionIds);
        }
    }
}

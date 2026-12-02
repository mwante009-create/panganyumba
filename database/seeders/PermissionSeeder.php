<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'view_properties', 'description' => 'View available properties.'],
            ['name' => 'create_property', 'description' => 'Create a new property listing.'],
            ['name' => 'edit_property', 'description' => 'Edit a property listing.'],
            ['name' => 'delete_property', 'description' => 'Delete a property listing.'],
            ['name' => 'manage_properties', 'description' => 'Manage properties.'],
            ['name' => 'create_application', 'description' => 'Submit a property rental application.'],
            ['name' => 'view_applications', 'description' => 'View property rental applications.'],
            ['name' => 'manage_applications', 'description' => 'Manage rental applications and leases.'],
            ['name' => 'manage_clients', 'description' => 'Manage clients.'],
            ['name' => 'manage_users', 'description' => 'Manage platform users.'],
            ['name' => 'manage_roles', 'description' => 'Manage roles and permissions.'],
            ['name' => 'view_reports', 'description' => 'View platform reports.'],
            ['name' => 'manage_settings', 'description' => 'Manage system settings.'],
            ['name' => 'view_payments', 'description' => 'View rental payments.'],
            ['name' => 'create_payment', 'description' => 'Create a rental payment request.'],
            ['name' => 'manage_payments', 'description' => 'Manage, confirm and reverse payments.'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                ['description' => $permission['description']]
            );
        }
    }
}

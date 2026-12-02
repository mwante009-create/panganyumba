<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed application test users.
     */
    public function run(): void
    {
        /*
         * TENANT
         */
        $tenant = User::updateOrCreate(
            [
                'email' => 'tenant@test.com',
            ],
            [
                'name' => 'Tenant Test',
                'password' => Hash::make('PangaNyumbaTest@2026'),
                'is_active' => true,
            ]
        );

        $tenantRole = Role::where(
            'name',
            'tenant'
        )->firstOrFail();

        $tenant->roles()->sync([
            $tenantRole->id,
        ]);


        /*
         * OWNER
         */
        $owner = User::updateOrCreate(
            [
                'email' => 'owner2@test.com',
            ],
            [
                'name' => 'Landlord Test',
                'password' => Hash::make('PangaNyumbaTest@2026'),
                'is_active' => true,
            ]
        );

        $ownerRole = Role::where(
            'name',
            'owner'
        )->firstOrFail();

        $owner->roles()->sync([
            $ownerRole->id,
        ]);


        /*
         * ADMIN
         */
        $admin = User::updateOrCreate(
            [
                'email' => 'admin@panganyumba.test',
            ],
            [
                'name' => 'Admin Test',
                'password' => Hash::make('PangaNyumbaTest@2026'),
                'is_active' => true,
            ]
        );

        $adminRole = Role::where(
            'name',
            'admin'
        )->firstOrFail();

        $admin->roles()->sync([
            $adminRole->id,
        ]);


        /*
         * AGENT
         */
        $agent = User::updateOrCreate(
            [
                'email' => 'agent@test.com',
            ],
            [
                'name' => 'Test Agent',
                'password' => Hash::make('password'),
            ]
        );

        $agentRole = Role::where(
            'name',
            'agent'
        )->firstOrFail();

        $agent->roles()->sync([
            $agentRole->id,
        ]);


        /*
         * PROPERTY MANAGER
         */
        $propertyManager = User::updateOrCreate(
            [
                'email' => 'manager@test.com',
            ],
            [
                'name' => 'Test Property Manager',
                'password' => Hash::make('password'),
            ]
        );

        $propertyManagerRole = Role::where(
            'name',
            'property_manager'
        )->firstOrFail();

        $propertyManager->roles()->sync([
            $propertyManagerRole->id,
        ]);
    }
}
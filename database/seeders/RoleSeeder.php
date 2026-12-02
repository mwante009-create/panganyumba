<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed application roles.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'tenant',
                'description' => 'A user who searches for and rents properties.',
            ],
            [
                'name' => 'owner',
                'description' => 'A property owner who lists and manages their properties.',
            ],
            [
                'name' => 'agent',
                'description' => 'A verified property agent who helps users find properties.',
            ],
            [
                'name' => 'property_manager',
                'description' => 'A user who manages properties on behalf of property owners.',
            ],
            [
                'name' => 'admin',
                'description' => 'A system administrator who manages the PangaNyumba platform.',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}
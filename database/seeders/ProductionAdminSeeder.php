<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * ProductionAdminSeeder
 *
 * Run once on a fresh production install:
 *   php artisan db:seed --class=ProductionAdminSeeder
 *
 * Creates:
 *  - All system roles (admin, property_manager, owner, agent, tenant)
 *  - All permissions with correct role assignments
 *  - Initial admin user (credentials supplied through environment)
 *  - Default system settings
 */
class ProductionAdminSeeder extends Seeder
{
    // ── Define all roles ────────────────────────────────────────────────
    private array $roles = [
        'admin'            => 'Msimamizi wa mfumo — ana ruhusa zote',
        'property_manager' => 'Msimamizi wa mali — anasimamia mali, mikataba na malipo',
        'owner'            => 'Mmiliki — anaweka na kusimamia mali zake',
        'agent'            => 'Wakala — anaweza kuona mali na maombi',
        'tenant'           => 'Mpangaji — anatafuta na kuomba mali',
    ];

    // ── Define all permissions and which roles get them ─────────────────
    private array $permissions = [
        'view_properties'      => ['admin','property_manager','owner','agent','tenant'],
        'create_property'      => ['admin','property_manager','owner'],
        'edit_property'        => ['admin','property_manager','owner'],
        'delete_property'      => ['admin','property_manager','owner'],
        'manage_applications'  => ['admin','property_manager','owner'],
        'create_application'   => ['admin','tenant'],
        'view_payments'        => ['admin','property_manager','owner','tenant'],
        'create_payment'       => ['admin','property_manager','tenant'],
        'manage_payments'      => ['admin','property_manager'],
        'view_reports'         => ['admin','property_manager'],
        'manage_users'         => ['admin'],
        'manage_roles'         => ['admin'],
        'manage_settings'      => ['admin'],
        'view_audit_logs'      => ['admin'],
    ];

    public function run(): void
    {
        $adminEmail = trim((string) env('PANGANYUMBA_ADMIN_EMAIL'));
        $adminPassword = (string) env('PANGANYUMBA_ADMIN_PASSWORD');
        $adminName = trim((string) env('PANGANYUMBA_ADMIN_NAME', 'PangaNyumba Admin'));

        if (! filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Set a valid PANGANYUMBA_ADMIN_EMAIL before seeding the production administrator.');
        }

        if (Str::length($adminPassword) < 16) {
            throw new InvalidArgumentException('PANGANYUMBA_ADMIN_PASSWORD must contain at least 16 characters.');
        }

        DB::transaction(function () use ($adminEmail, $adminPassword, $adminName) {

            // ── 1. Create Roles ────────────────────────────────────────
            $createdRoles = [];
            foreach ($this->roles as $name => $description) {
                $role = Role::firstOrCreate(
                    ['name' => $name],
                    ['description' => $description]
                );
                $createdRoles[$name] = $role;
                $this->command->line("  ✓ Role: <info>{$name}</info>");
            }

            // ── 2. Create Permissions & assign to roles ────────────────
            foreach ($this->permissions as $permName => $assignedRoles) {
                $perm = Permission::firstOrCreate(
                    ['name' => $permName],
                    ['description' => ucwords(str_replace('_', ' ', $permName))]
                );

                $roleIds = collect($assignedRoles)
                    ->map(fn ($r) => $createdRoles[$r]?->id)
                    ->filter()
                    ->all();

                $perm->roles()->syncWithoutDetaching($roleIds);
                $this->command->line("  ✓ Permission: <info>{$permName}</info> → " . implode(', ', $assignedRoles));
            }

            // ── 3. Create admin user ───────────────────────────────────
            $adminRole = $createdRoles['admin'];

            $admin = User::firstOrCreate(
                ['email' => $adminEmail],
                [
                    'name'      => $adminName !== '' ? $adminName : 'PangaNyumba Admin',
                    'password'  => Hash::make($adminPassword),
                    'is_active' => true,
                ]
            );

            $admin->roles()->syncWithoutDetaching([$adminRole->id]);

            // Mark email as verified so admin can access everything
            if (! $admin->hasVerifiedEmail()) {
                $admin->markEmailAsVerified();
            }

            $this->command->line('  ✓ Production administrator is ready.');

            // ── 4. Default system settings ────────────────────────────
            $defaults = [
                'site_name'          => 'PangaNyumba',
                'site_tagline'       => 'Nyumba sahihi. Eneo sahihi.',
                'contact_phone'      => '+255763495509',
                'contact_email'      => 'info@panganyumba.co.tz',
                'contact_whatsapp'   => '255763495509',
                'currency'           => 'TZS',
                'max_property_images'=> '10',
                'allow_registration' => 'true',
                'maintenance_mode'   => 'false',
            ];

            foreach ($defaults as $key => $value) {
                Setting::firstOrCreate(['key' => $key], ['value' => $value]);
            }

            $this->command->line("  ✓ System settings: <info>" . count($defaults) . " defaults set</info>");
        });

        $this->command->newLine();
        $this->command->info('✅ PangaNyumba production setup complete!');
        $this->command->newLine();
        $this->command->comment('Administrator credentials are provided securely through environment variables.');
    }
}

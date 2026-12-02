<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TestAccountsSeeder extends Seeder
{
    /**
     * Create the three official PangaNyumba test accounts.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'PangaNyumba Test Admin',
                'email' => 'admin.test@panganyumba.test',
                'role' => 'admin',
            ],
            [
                'name' => 'PangaNyumba Test Tenant',
                'email' => 'tenant.test@panganyumba.test',
                'role' => 'tenant',
            ],
            [
                'name' => 'PangaNyumba Test Owner',
                'email' => 'owner.test@panganyumba.test',
                'role' => 'owner',
            ],
        ];

        $defaultPassword = 'PangaNyumbaTest@2026';

        DB::transaction(function () use (
            $accounts,
            $defaultPassword
        ) {
            foreach ($accounts as $account) {

                /*
                 * Confirm that the required role exists.
                 */
                $role = Role::where(
                    'name',
                    $account['role']
                )->first();

                if (! $role) {
                    throw new RuntimeException(
                        "Role '{$account['role']}' haipo kwenye database. "
                        ."Hakikisha roles zimeundwa kwanza."
                    );
                }

                /*
                 * Create account only if it does not exist.
                 * Existing passwords are preserved.
                 */
                $user = User::firstOrCreate(
                    [
                        'email' => $account['email'],
                    ],
                    [
                        'name' => $account['name'],
                        'password' => $defaultPassword,
                        'is_active' => true,
                    ]
                );

                /*
                 * Ensure dedicated test accounts are active.
                 */
                if (! $user->is_active) {
                    $user->is_active = true;
                    $user->save();
                }

                /*
                 * Attach the required role without removing
                 * any other existing roles.
                 */
                $user->roles()->syncWithoutDetaching([
                    $role->id,
                ]);

                $this->command->info(
                    "Account ready: {$account['email']} "
                    ."| Role: {$account['role']}"
                );
            }
        });

        $this->command->newLine();

        $this->command->info(
            'PangaNyumba test accounts are ready.'
        );
    }
}

<?php

namespace App\Services;

use App\Models\User;

class PermissionService
{
    /**
     * Check one permission.
     */
    public function can(
        ?User $user,
        string $permission
    ): bool {
        if (! $user) {
            return false;
        }

        return $user->hasPermission($permission);
    }

    /**
     * Check whether user has at least one permission.
     */
    public function canAny(
        ?User $user,
        array $permissions
    ): bool {
        if (! $user) {
            return false;
        }

        return $user->hasAnyPermission($permissions);
    }

    /**
     * Check whether user has all permissions.
     */
    public function canAll(
        ?User $user,
        array $permissions
    ): bool {
        if (! $user) {
            return false;
        }

        return $user->hasAllPermissions($permissions);
    }
}
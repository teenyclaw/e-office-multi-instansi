<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Create all permissions (team-independent).
        foreach (config('eoffice.permissions') as $group) {
            foreach ($group as $permission) {
                Permission::findOrCreate($permission, 'web');
            }
        }

        // Global Super Admin role lives under the null team.
        app(PermissionRegistrar::class)->setPermissionsTeamId(null);
        Role::findOrCreate('Super Admin', 'web');
    }
}

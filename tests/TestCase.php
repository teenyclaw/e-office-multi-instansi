<?php

namespace Tests;

use App\Models\Instansi;
use App\Models\User;
use App\Services\InstansiProvisioner;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    protected function seedPermissions(): void
    {
        foreach (config('eoffice.permissions') as $group) {
            foreach ($group as $permission) {
                Permission::findOrCreate($permission, 'web');
            }
        }
        app(PermissionRegistrar::class)->setPermissionsTeamId(null);
        Role::findOrCreate('Super Admin', 'web');
    }

    protected function makeInstansi(string $slug = 'instansi-uji'): Instansi
    {
        $instansi = Instansi::factory()->create(['slug' => $slug]);
        app(InstansiProvisioner::class)->provision($instansi);

        return $instansi;
    }

    protected function makeUser(Instansi $instansi, string $role): User
    {
        $user = User::factory()->create([
            'instansi_id' => $instansi->id,
            'password' => Hash::make('password'),
        ]);
        app(PermissionRegistrar::class)->setPermissionsTeamId($instansi->id);
        $user->assignRole($role);

        return $user;
    }

    protected function makeSuperAdmin(): User
    {
        return User::factory()->create(['instansi_id' => null]);
    }
}

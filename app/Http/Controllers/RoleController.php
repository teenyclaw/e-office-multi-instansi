<?php

namespace App\Http\Controllers;

use App\Support\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public function __construct(protected Tenant $tenant) {}

    public function index()
    {
        $teamId = app(PermissionRegistrar::class)->getPermissionsTeamId();
        $roles = Role::where('team_id', $teamId)->withCount('permissions')->get();

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissionGroups = config('eoffice.permissions');

        return view('roles.create', compact('permissionGroups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'permissions' => ['array'],
            'permissions.*' => ['string'],
        ]);

        $role = Role::findOrCreate($data['name'], 'web');
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Role berhasil dibuat.');
    }

    public function edit(Role $role)
    {
        $this->guardTeam($role);
        $permissionGroups = config('eoffice.permissions');
        $assigned = $role->permissions->pluck('name')->toArray();

        return view('roles.edit', compact('role', 'permissionGroups', 'assigned'));
    }

    public function update(Request $request, Role $role)
    {
        $this->guardTeam($role);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)->where('team_id', $role->team_id)],
            'permissions' => ['array'],
            'permissions.*' => ['string'],
        ]);

        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        $this->guardTeam($role);
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }

    protected function guardTeam(Role $role): void
    {
        $teamId = app(PermissionRegistrar::class)->getPermissionsTeamId();
        if (! $this->tenant && $role->team_id !== $teamId) {
            abort(403);
        }
        if ($this->tenant->check() && $role->team_id !== $teamId) {
            abort(403, 'Role bukan milik instansi Anda.');
        }
    }
}

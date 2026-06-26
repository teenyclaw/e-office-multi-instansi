<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Unit;
use App\Models\User;
use App\Support\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserController extends Controller
{
    public function __construct(protected Tenant $tenant) {}

    public function index(Request $request)
    {
        $users = $this->scopedQuery()
            ->with('unit')
            ->when($request->search, fn ($q) => $q->where(fn ($x) => $x
                ->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create', $this->formData());
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'nip' => $data['nip'] ?? null,
            'jabatan' => $data['jabatan'] ?? null,
            'unit_id' => $data['unit_id'] ?? null,
            'password' => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active', true),
        ]);
        $user->instansi_id = $this->tenant->id();
        $user->save();

        $this->assignRole($user, $data['role']);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function show(User $user)
    {
        $this->authorizeTenant($user);
        $user->load('unit', 'loginHistories');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->authorizeTenant($user);

        return view('users.edit', array_merge($this->formData(), ['user' => $user]));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->authorizeTenant($user);
        $data = $request->validated();

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'nip' => $data['nip'] ?? null,
            'jabatan' => $data['jabatan'] ?? null,
            'unit_id' => $data['unit_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        $this->assignRole($user, $data['role']);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->authorizeTenant($user);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function resetPassword(User $user)
    {
        $this->authorizeTenant($user);
        $newPassword = Str::password(10);
        $user->update(['password' => Hash::make($newPassword)]);

        return back()->with('success', "Password direset menjadi: {$newPassword}");
    }

    public function toggleActive(User $user)
    {
        $this->authorizeTenant($user);
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status akun diperbarui.');
    }

    protected function scopedQuery()
    {
        $query = User::query()->whereNotNull('instansi_id');
        if ($this->tenant->check()) {
            $query->where('instansi_id', $this->tenant->id());
        }

        return $query;
    }

    protected function formData(): array
    {
        $roles = config('eoffice.instansi_roles');
        $units = Unit::orderBy('nama')->get();

        return compact('roles', 'units');
    }

    protected function assignRole(User $user, string $role): void
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId($user->instansi_id);
        Role::findOrCreate($role, 'web');
        $user->syncRoles([$role]);
    }

    protected function authorizeTenant(User $user): void
    {
        if ($this->tenant->check() && $user->instansi_id !== $this->tenant->id()) {
            abort(403, 'Pengguna bukan bagian dari instansi Anda.');
        }
    }
}

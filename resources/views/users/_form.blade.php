@php $user = $user ?? null; $currentRole = $user?->getRoleNames()->first(); @endphp
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Nama <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">NIP</label>
        <input type="text" name="nip" value="{{ old('nip', $user->nip ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Jabatan</label>
        <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Unit</label>
        <select name="unit_id" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
            <option value="">- Pilih Unit -</option>
            @foreach ($units as $unit)
                <option value="{{ $unit->id }}" @selected(old('unit_id', $user->unit_id ?? '') == $unit->id)>{{ $unit->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Role <span class="text-red-500">*</span></label>
        <select name="role" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700" required>
            @foreach ($roles as $role)
                <option value="{{ $role }}" @selected(old('role', $currentRole) == $role)>{{ $role }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input type="password" name="password" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600">
            Akun Aktif
        </label>
    </div>
</div>

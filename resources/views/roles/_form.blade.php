@php $assigned = $assigned ?? []; $role = $role ?? null; @endphp
<div class="mb-5">
    <label class="mb-1 block text-sm font-medium">Nama Role <span class="text-red-500">*</span></label>
    <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 sm:w-80">
</div>

<div x-data="{ all: false }">
    <div class="mb-3">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" x-model="all" @change="$root.querySelectorAll('input[name=\'permissions[]\']').forEach(c => c.checked = all)" class="rounded border-gray-300 text-brand-600">
            Pilih Semua Permission
        </label>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($permissionGroups as $group => $permissions)
            <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                <p class="mb-2 text-sm font-semibold">{{ $group }}</p>
                <div class="space-y-1.5">
                    @foreach ($permissions as $perm)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="permissions[]" value="{{ $perm }}" @checked(in_array($perm, old('permissions', $assigned))) class="rounded border-gray-300 text-brand-600">
                            <span class="text-gray-600 dark:text-gray-300">{{ $perm }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

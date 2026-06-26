@extends('layouts.admin')

@section('title', 'Role & Permission')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Role & Permission</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Daftar Role</x-slot:title>
        <x-slot:actions>
            @can('role.manage')
                <a href="{{ route('roles.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Tambah Role</a>
            @endcan
        </x-slot:actions>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr><th class="px-3 py-2">Role</th><th class="px-3 py-2">Jumlah Permission</th><th class="px-3 py-2 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($roles as $role)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-medium">{{ $role->name }}</td>
                            <td class="px-3 py-2">{{ $role->permissions_count }}</td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    @can('role.manage')
                                        <a href="{{ route('roles.edit', $role) }}" class="text-amber-600 hover:underline">Atur Permission</a>
                                        <form method="POST" action="{{ route('roles.destroy', $role) }}" onsubmit="return confirm('Hapus role ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-3 py-8 text-center text-gray-400">Belum ada role</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection

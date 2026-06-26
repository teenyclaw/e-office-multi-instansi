@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Pengguna</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Daftar Pengguna</x-slot:title>
        <x-slot:actions>
            @can('user.create')
                <a href="{{ route('users.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Tambah Pengguna</a>
            @endcan
        </x-slot:actions>

        <form method="GET" class="mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email..."
                   class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 sm:w-64">
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr>
                        <th class="px-3 py-2">Nama</th>
                        <th class="px-3 py-2">Email</th>
                        <th class="px-3 py-2">Jabatan</th>
                        <th class="px-3 py-2">Role</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($users as $u)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-medium">{{ $u->name }}</td>
                            <td class="px-3 py-2 text-gray-500">{{ $u->email }}</td>
                            <td class="px-3 py-2">{{ $u->jabatan ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $u->getRoleNames()->first() ?? '-' }}</td>
                            <td class="px-3 py-2"><x-badge :color="$u->is_active ? 'green' : 'red'">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge></td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('users.show', $u) }}" class="text-brand-600 hover:underline">Detail</a>
                                    @can('user.update')
                                        <a href="{{ route('users.edit', $u) }}" class="text-amber-600 hover:underline">Edit</a>
                                    @endcan
                                    @can('user.delete')
                                        <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-8 text-center text-gray-400">Belum ada pengguna</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </x-card>
@endsection

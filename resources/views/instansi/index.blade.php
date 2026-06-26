@extends('layouts.admin')

@section('title', 'Instansi')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Instansi</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Daftar Instansi</x-slot:title>
        <x-slot:actions>
            <a href="{{ route('instansi.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Tambah Instansi</a>
        </x-slot:actions>

        <form method="GET" class="mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari instansi..."
                   class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 sm:w-64">
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr>
                        <th class="px-3 py-2">Nama</th>
                        <th class="px-3 py-2">Slug</th>
                        <th class="px-3 py-2">Pengguna</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($instansi as $row)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-medium">{{ $row->nama }}</td>
                            <td class="px-3 py-2 text-gray-500">{{ $row->slug }}</td>
                            <td class="px-3 py-2">{{ $row->users_count }}</td>
                            <td class="px-3 py-2">
                                <x-badge :color="$row->is_active ? 'green' : 'red'">{{ $row->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('instansi.show', $row) }}" class="text-brand-600 hover:underline">Detail</a>
                                    <a href="{{ route('instansi.edit', $row) }}" class="text-amber-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('instansi.destroy', $row) }}" onsubmit="return confirm('Hapus instansi ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-gray-400">Belum ada instansi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $instansi->links() }}</div>
    </x-card>
@endsection

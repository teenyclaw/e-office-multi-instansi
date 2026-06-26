@extends('layouts.admin')

@section('title', 'Kategori Surat')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Kategori Surat</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Daftar Kategori</x-slot:title>
        <x-slot:actions>
            @can('kategori.create')
                <a href="{{ route('kategori.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Tambah Kategori</a>
            @endcan
        </x-slot:actions>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr><th class="px-3 py-2">Nama</th><th class="px-3 py-2">Kode</th><th class="px-3 py-2">Tipe</th><th class="px-3 py-2">Status</th><th class="px-3 py-2 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($kategori as $k)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-medium">{{ $k->nama }}</td>
                            <td class="px-3 py-2 text-gray-500">{{ $k->kode ?? '-' }}</td>
                            <td class="px-3 py-2 capitalize">{{ $k->tipe }}</td>
                            <td class="px-3 py-2"><x-badge :color="$k->is_active ? 'green' : 'red'">{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge></td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    @can('kategori.update')<a href="{{ route('kategori.edit', $k) }}" class="text-amber-600 hover:underline">Edit</a>@endcan
                                    @can('kategori.delete')<form method="POST" action="{{ route('kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form>@endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-gray-400">Belum ada kategori</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $kategori->links() }}</div>
    </x-card>
@endsection

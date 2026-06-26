@extends('layouts.admin')

@section('title', 'Struktur Organisasi')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Struktur Organisasi</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Daftar Unit</x-slot:title>
        <x-slot:actions>
            @can('unit.create')
                <a href="{{ route('unit.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Tambah Unit</a>
            @endcan
        </x-slot:actions>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr><th class="px-3 py-2">Nama</th><th class="px-3 py-2">Kode</th><th class="px-3 py-2">Induk</th><th class="px-3 py-2">Level</th><th class="px-3 py-2 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($units as $unit)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-medium" style="padding-left: {{ 12 + $unit->level * 20 }}px">{{ $unit->nama }}</td>
                            <td class="px-3 py-2 text-gray-500">{{ $unit->kode ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $unit->parent?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $unit->level }}</td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    @can('unit.update')<a href="{{ route('unit.edit', $unit) }}" class="text-amber-600 hover:underline">Edit</a>@endcan
                                    @can('unit.delete')
                                        <form method="POST" action="{{ route('unit.destroy', $unit) }}" onsubmit="return confirm('Hapus unit ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-gray-400">Belum ada unit</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $units->links() }}</div>
    </x-card>
@endsection

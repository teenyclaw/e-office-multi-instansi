@extends('layouts.admin')

@section('title', 'Surat Keluar')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Surat Keluar</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Daftar Surat Keluar</x-slot:title>
        <x-slot:actions>
            @can('surat-keluar.create')
                <a href="{{ route('surat-keluar.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Buat Surat</a>
            @endcan
        </x-slot:actions>

        <form method="GET" class="mb-4 grid grid-cols-1 gap-2 sm:grid-cols-4">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari perihal / nomor / tujuan..." class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 sm:col-span-2">
            <select name="status" class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                <option value="">Semua Status</option>
                @foreach (['draft','review','ditandatangani','dikirim','arsip'] as $s)
                    <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white dark:bg-gray-600">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr>
                        <th class="px-3 py-2">Nomor Surat</th>
                        <th class="px-3 py-2">Perihal</th>
                        <th class="px-3 py-2">Tujuan</th>
                        <th class="px-3 py-2">Kategori</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($surat as $s)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-mono text-xs">{{ $s->nomor_surat ?? '(belum ada)' }}</td>
                            <td class="px-3 py-2 font-medium">{{ $s->perihal }}</td>
                            <td class="px-3 py-2">{{ $s->tujuan }}</td>
                            <td class="px-3 py-2">{{ $s->kategori?->nama ?? '-' }}</td>
                            <td class="px-3 py-2"><x-status-badge :status="$s->status" /></td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('surat-keluar.show', $s) }}" class="text-brand-600 hover:underline">Detail</a>
                                    @can('surat-keluar.update')<a href="{{ route('surat-keluar.edit', $s) }}" class="text-amber-600 hover:underline">Edit</a>@endcan
                                    @can('surat-keluar.delete')<form method="POST" action="{{ route('surat-keluar.destroy', $s) }}" onsubmit="return confirm('Hapus surat ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form>@endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-8 text-center text-gray-400">Belum ada surat keluar</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $surat->links() }}</div>
    </x-card>
@endsection

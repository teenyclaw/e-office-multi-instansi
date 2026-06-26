@extends('layouts.admin')

@section('title', 'Surat Masuk')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Surat Masuk</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Daftar Surat Masuk</x-slot:title>
        <x-slot:actions>
            @can('surat-masuk.create')
                <a href="{{ route('surat-masuk.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Catat Surat</a>
            @endcan
        </x-slot:actions>

        <form method="GET" class="mb-4 grid grid-cols-1 gap-2 sm:grid-cols-4">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari perihal / nomor / asal..." class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 sm:col-span-2">
            <select name="status" class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                <option value="">Semua Status</option>
                @foreach (['baru','diproses','disposisi','selesai','arsip'] as $s)
                    <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <select name="kategori_id" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" @selected(($filters['kategori_id'] ?? '') == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white dark:bg-gray-600">Filter</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr>
                        <th class="px-3 py-2">No. Agenda</th>
                        <th class="px-3 py-2">Perihal</th>
                        <th class="px-3 py-2">Asal</th>
                        <th class="px-3 py-2">Tgl Surat</th>
                        <th class="px-3 py-2">Kategori</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($surat as $s)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-mono text-xs">{{ $s->nomor_agenda }}</td>
                            <td class="px-3 py-2 font-medium">{{ $s->perihal }}</td>
                            <td class="px-3 py-2">{{ $s->asal_surat }}</td>
                            <td class="px-3 py-2">{{ $s->tanggal_surat?->format('d/m/Y') }}</td>
                            <td class="px-3 py-2">{{ $s->kategori?->nama ?? '-' }}</td>
                            <td class="px-3 py-2"><x-status-badge :status="$s->status" /></td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('surat-masuk.show', $s) }}" class="text-brand-600 hover:underline">Detail</a>
                                    @can('surat-masuk.update')<a href="{{ route('surat-masuk.edit', $s) }}" class="text-amber-600 hover:underline">Edit</a>@endcan
                                    @can('surat-masuk.delete')<form method="POST" action="{{ route('surat-masuk.destroy', $s) }}" onsubmit="return confirm('Hapus surat ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form>@endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-3 py-8 text-center text-gray-400">Belum ada surat masuk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $surat->links() }}</div>
    </x-card>
@endsection

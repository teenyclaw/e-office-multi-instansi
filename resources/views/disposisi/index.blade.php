@extends('layouts.admin')

@section('title', 'Disposisi')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Disposisi</li>@endsection

@section('content')
    <x-card title="Daftar Disposisi">
        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <select name="status" class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                <option value="">Semua Status</option>
                @foreach (['menunggu','proses','selesai'] as $s)
                    <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <select name="prioritas" class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                <option value="">Semua Prioritas</option>
                @foreach (['rendah','normal','tinggi','urgent'] as $p)
                    <option value="{{ $p }}" @selected(($filters['prioritas'] ?? '') === $p)>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white dark:bg-gray-600">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr>
                        <th class="px-3 py-2">Perihal Surat</th>
                        <th class="px-3 py-2">Dari</th>
                        <th class="px-3 py-2">Kepada</th>
                        <th class="px-3 py-2">Prioritas</th>
                        <th class="px-3 py-2">Deadline</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($disposisi as $d)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-medium">{{ $d->suratMasuk?->perihal }}</td>
                            <td class="px-3 py-2">{{ $d->pengirim?->name }}</td>
                            <td class="px-3 py-2">{{ $d->penerima?->name }}</td>
                            <td class="px-3 py-2"><x-status-badge :status="$d->prioritas" /></td>
                            <td class="px-3 py-2">{{ $d->deadline?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-3 py-2"><x-status-badge :status="$d->status_tindak_lanjut" /></td>
                            <td class="px-3 py-2 text-right"><a href="{{ route('disposisi.show', $d) }}" class="text-brand-600 hover:underline">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-3 py-8 text-center text-gray-400">Belum ada disposisi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $disposisi->links() }}</div>
    </x-card>
@endsection

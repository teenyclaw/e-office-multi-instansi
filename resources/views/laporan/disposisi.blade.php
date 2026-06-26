@extends('layouts.admin')

@section('title', 'Laporan Disposisi')
@section('breadcrumb')<li>/</li><li><a href="{{ route('laporan.index') }}" class="hover:text-brand-600">Laporan</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Disposisi</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Laporan Disposisi</x-slot:title>
        <x-slot:actions>
            <div class="flex gap-2">
                <a href="{{ route('laporan.export', ['jenis' => 'disposisi', 'format' => 'pdf']) }}" class="rounded-lg bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700">Export PDF</a>
                <a href="{{ route('laporan.export', ['jenis' => 'disposisi', 'format' => 'excel']) }}" class="rounded-lg bg-green-600 px-3 py-1.5 text-sm text-white hover:bg-green-700">Export Excel</a>
            </div>
        </x-slot:actions>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr><th class="px-3 py-2">Perihal Surat</th><th class="px-3 py-2">Dari</th><th class="px-3 py-2">Kepada</th><th class="px-3 py-2">Prioritas</th><th class="px-3 py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($data as $d)
                        <tr><td class="px-3 py-2">{{ $d->suratMasuk?->perihal }}</td><td class="px-3 py-2">{{ $d->pengirim?->name }}</td><td class="px-3 py-2">{{ $d->penerima?->name }}</td><td class="px-3 py-2"><x-status-badge :status="$d->prioritas" /></td><td class="px-3 py-2"><x-status-badge :status="$d->status_tindak_lanjut" /></td></tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-gray-400">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-sm text-gray-500">Total: {{ $data->count() }} disposisi</p>
    </x-card>
@endsection

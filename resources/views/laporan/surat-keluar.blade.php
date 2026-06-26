@extends('layouts.admin')

@section('title', 'Laporan Surat Keluar')
@section('breadcrumb')<li>/</li><li><a href="{{ route('laporan.index') }}" class="hover:text-brand-600">Laporan</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Surat Keluar</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Laporan Surat Keluar</x-slot:title>
        <x-slot:actions>
            <div class="flex gap-2">
                <a href="{{ route('laporan.export', ['jenis' => 'surat-keluar', 'format' => 'pdf', ...request()->query()]) }}" class="rounded-lg bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700">Export PDF</a>
                <a href="{{ route('laporan.export', ['jenis' => 'surat-keluar', 'format' => 'excel', ...request()->query()]) }}" class="rounded-lg bg-green-600 px-3 py-1.5 text-sm text-white hover:bg-green-700">Export Excel</a>
            </div>
        </x-slot:actions>

        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun" class="w-32 rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
            <select name="status" class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                <option value="">Semua Status</option>
                @foreach (['draft','review','ditandatangani','dikirim','arsip'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach
            </select>
            <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white dark:bg-gray-600">Terapkan</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr><th class="px-3 py-2">Nomor</th><th class="px-3 py-2">Perihal</th><th class="px-3 py-2">Tujuan</th><th class="px-3 py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($data as $s)
                        <tr><td class="px-3 py-2 font-mono text-xs">{{ $s->nomor_surat ?? '-' }}</td><td class="px-3 py-2">{{ $s->perihal }}</td><td class="px-3 py-2">{{ $s->tujuan }}</td><td class="px-3 py-2"><x-status-badge :status="$s->status" /></td></tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-8 text-center text-gray-400">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-sm text-gray-500">Total: {{ $data->count() }} surat</p>
    </x-card>
@endsection

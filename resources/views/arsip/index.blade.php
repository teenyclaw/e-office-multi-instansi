@extends('layouts.admin')

@section('title', 'Arsip Digital')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Arsip Digital</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Pencarian Arsip</x-slot:title>

        <div class="mb-4 flex gap-2">
            <a href="{{ route('arsip.index', ['jenis' => 'masuk']) }}" class="rounded-lg px-4 py-2 text-sm font-medium {{ $jenis === 'masuk' ? 'bg-brand-600 text-white' : 'border border-gray-300 dark:border-gray-600' }}">Surat Masuk</a>
            <a href="{{ route('arsip.index', ['jenis' => 'keluar']) }}" class="rounded-lg px-4 py-2 text-sm font-medium {{ $jenis === 'keluar' ? 'bg-brand-600 text-white' : 'border border-gray-300 dark:border-gray-600' }}">Surat Keluar</a>
        </div>

        <form method="GET" class="mb-4 grid grid-cols-1 gap-2 sm:grid-cols-5">
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari cepat..." class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 sm:col-span-2">
            <select name="tahun" class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                <option value="">Semua Tahun</option>
                @foreach ($tahunList as $t)<option value="{{ $t }}" @selected(($filters['tahun'] ?? '') == $t)>{{ $t }}</option>@endforeach
            </select>
            <select name="kategori_id" class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $k)<option value="{{ $k->id }}" @selected(($filters['kategori_id'] ?? '') == $k->id)>{{ $k->nama }}</option>@endforeach
            </select>
            <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white dark:bg-gray-600">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr><th class="px-3 py-2">Nomor</th><th class="px-3 py-2">Perihal</th><th class="px-3 py-2">{{ $jenis === 'masuk' ? 'Asal' : 'Tujuan' }}</th><th class="px-3 py-2">Kategori</th><th class="px-3 py-2">Status</th><th class="px-3 py-2 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($arsip as $a)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-mono text-xs">{{ $a->nomor_surat ?? $a->nomor_agenda ?? '-' }}</td>
                            <td class="px-3 py-2 font-medium">{{ $a->perihal }}</td>
                            <td class="px-3 py-2">{{ $jenis === 'masuk' ? $a->asal_surat : $a->tujuan }}</td>
                            <td class="px-3 py-2">{{ $a->kategori?->nama ?? '-' }}</td>
                            <td class="px-3 py-2"><x-status-badge :status="$a->status" /></td>
                            <td class="px-3 py-2 text-right">
                                <a href="{{ $jenis === 'masuk' ? route('surat-masuk.show', $a) : route('surat-keluar.show', $a) }}" class="text-brand-600 hover:underline">Buka</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-8 text-center text-gray-400">Tidak ada arsip ditemukan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $arsip->links() }}</div>
    </x-card>
@endsection

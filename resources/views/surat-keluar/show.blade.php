@extends('layouts.admin')

@section('title', 'Detail Surat Keluar')
@section('breadcrumb')<li>/</li><li><a href="{{ route('surat-keluar.index') }}" class="hover:text-brand-600">Surat Keluar</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Detail</li>@endsection

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Informasi Surat">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
                    <div><dt class="text-xs text-gray-400">Nomor Surat</dt><dd class="font-mono">{{ $suratKeluar->nomor_surat ?? '(belum ditandatangani)' }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Tujuan</dt><dd>{{ $suratKeluar->tujuan }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-gray-400">Perihal</dt><dd class="font-medium">{{ $suratKeluar->perihal }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Kategori</dt><dd>{{ $suratKeluar->kategori?->nama ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Status</dt><dd><x-status-badge :status="$suratKeluar->status" /></dd></div>
                    <div><dt class="text-xs text-gray-400">Penandatangan</dt><dd>{{ $suratKeluar->penandatangan?->name ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Tgl Tanda Tangan</dt><dd>{{ $suratKeluar->ditandatangani_at?->format('d M Y H:i') ?? '-' }}</dd></div>
                </dl>
            </x-card>

            <x-card title="Isi Surat">
                <div class="prose prose-sm max-w-none rounded-lg border border-gray-100 bg-white p-6 text-black dark:border-gray-700">
                    {!! $suratKeluar->isi !!}
                </div>
            </x-card>

            <x-card title="Riwayat Revisi">
                @forelse ($suratKeluar->revisis as $rev)
                    <div class="flex items-start justify-between border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                        <div>
                            <p class="text-sm font-medium">Versi {{ $rev->versi }}</p>
                            <p class="text-xs text-gray-500">{{ $rev->catatan }} &middot; {{ $rev->pembuat?->name }} &middot; {{ $rev->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-gray-400">Belum ada revisi</p>
                @endforelse
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Aksi">
                <div class="space-y-2">
                    <a href="{{ route('surat-keluar.cetak', $suratKeluar) }}" target="_blank" class="block w-full rounded-lg bg-gray-800 px-4 py-2 text-center text-sm font-medium text-white hover:bg-gray-900 dark:bg-gray-600">Cetak / Unduh PDF</a>
                    @can('surat-keluar.sign')
                        @if (! $suratKeluar->nomor_surat || $suratKeluar->status !== 'ditandatangani')
                            <form method="POST" action="{{ route('surat-keluar.tandatangani', $suratKeluar) }}" onsubmit="return confirm('Tanda tangani surat ini? Nomor surat akan dibuat otomatis.')">
                                @csrf
                                <button class="w-full rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">Tanda Tangani & Beri Nomor</button>
                            </form>
                        @endif
                    @endcan
                    @can('surat-keluar.update')
                        <a href="{{ route('surat-keluar.edit', $suratKeluar) }}" class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-center text-sm dark:border-gray-600">Edit Draft</a>
                    @endcan
                </div>
            </x-card>

            @if ($suratKeluar->lampirans->count())
                <x-card title="Lampiran">
                    @foreach ($suratKeluar->lampirans as $lampiran)
                        <a href="{{ route('arsip.download', $lampiran) }}" class="block text-sm text-brand-600 hover:underline">{{ $lampiran->nama_file }}</a>
                    @endforeach
                </x-card>
            @endif
        </div>
    </div>
@endsection

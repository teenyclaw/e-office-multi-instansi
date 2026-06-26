@extends('layouts.admin')

@section('title', 'Detail Instansi')
@section('breadcrumb')<li>/</li><li><a href="{{ route('instansi.index') }}" class="hover:text-brand-600">Instansi</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Detail</li>@endsection

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        <x-stat-card label="Pengguna" :value="$instansi->users_count" icon="inbox" />
        <x-stat-card label="Unit" :value="$instansi->units_count" icon="share" color="purple" />
        <x-stat-card label="Kategori" :value="$instansi->kategori_surats_count" icon="outbox" color="amber" />
        <x-stat-card label="Surat Masuk" :value="$instansi->surat_masuks_count" icon="inbox" color="brand" />
        <x-stat-card label="Surat Keluar" :value="$instansi->surat_keluars_count" icon="outbox" color="green" />
    </div>

    <div class="mt-6">
        <x-card title="Informasi Instansi">
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div><dt class="text-xs text-gray-400">Nama</dt><dd>{{ $instansi->nama }}</dd></div>
                <div><dt class="text-xs text-gray-400">Slug</dt><dd>{{ $instansi->slug }}</dd></div>
                <div><dt class="text-xs text-gray-400">Alamat</dt><dd>{{ $instansi->alamat ?? '-' }}</dd></div>
                <div><dt class="text-xs text-gray-400">Telepon</dt><dd>{{ $instansi->telepon ?? '-' }}</dd></div>
                <div><dt class="text-xs text-gray-400">Email</dt><dd>{{ $instansi->email ?? '-' }}</dd></div>
                <div><dt class="text-xs text-gray-400">Website</dt><dd>{{ $instansi->website ?? '-' }}</dd></div>
                <div><dt class="text-xs text-gray-400">Format Penomoran</dt><dd class="font-mono text-xs">{{ $instansi->penomoran_format }}</dd></div>
                <div><dt class="text-xs text-gray-400">Status</dt><dd><x-badge :color="$instansi->is_active ? 'green' : 'red'">{{ $instansi->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge></dd></div>
            </dl>
        </x-card>
    </div>
@endsection

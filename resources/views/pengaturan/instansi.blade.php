@extends('layouts.admin')

@section('title', 'Pengaturan Instansi')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Pengaturan Instansi</li>@endsection

@section('content')
    <x-card title="Pengaturan: {{ $instansi->nama }}">
        <form method="POST" action="{{ route('pengaturan.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Nama Instansi</label>
                    <input type="text" name="nama" value="{{ old('nama', $instansi->nama) }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $instansi->telepon) }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email', $instansi->email) }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Website</label>
                    <input type="text" name="website" value="{{ old('website', $instansi->website) }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium">Alamat</label>
                    <textarea name="alamat" rows="2" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">{{ old('alamat', $instansi->alamat) }}</textarea>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Format Penomoran</label>
                    <input type="text" name="penomoran_format" value="{{ old('penomoran_format', $instansi->penomoran_format) }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                    <p class="mt-1 text-xs text-gray-400">{nomor} {kode} {instansi} {bulan_romawi} {tahun}</p>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Format Tanggal</label>
                    <input type="text" name="format_tanggal" value="{{ old('format_tanggal', $instansi->format_tanggal) }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Warna Tema</label>
                    <input type="color" name="theme_color" value="{{ old('theme_color', $instansi->theme_color) }}" class="h-10 w-20 rounded border-gray-300">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Logo</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-sm">
                    @if ($instansi->logo)<img src="{{ Storage::url($instansi->logo) }}" class="mt-2 h-12">@endif
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium">Kop Surat (HTML)</label>
                    <textarea name="kop_surat" rows="4" class="w-full rounded-lg border-gray-300 font-mono text-xs dark:border-gray-600 dark:bg-gray-700">{{ old('kop_surat', $instansi->kop_surat) }}</textarea>
                </div>
            </div>
            <div class="mt-6">
                <button class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Pengaturan</button>
            </div>
        </form>
    </x-card>
@endsection

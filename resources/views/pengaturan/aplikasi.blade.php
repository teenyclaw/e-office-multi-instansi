@extends('layouts.admin')

@section('title', 'Pengaturan Aplikasi')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Pengaturan Aplikasi</li>@endsection

@section('content')
    <x-card title="Pengaturan Global Aplikasi">
        <form method="POST" action="{{ route('pengaturan.aplikasi.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Nama Aplikasi</label>
                    <input type="text" name="app_name" value="{{ old('app_name', $settings['app_name'] ?? config('app.name')) }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Warna Tema Default</label>
                    <input type="color" name="app_theme" value="{{ old('app_theme', $settings['app_theme'] ?? '#2563eb') }}" class="h-10 w-20 rounded border-gray-300">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Format Tanggal Default</label>
                    <input type="text" name="format_tanggal" value="{{ old('format_tanggal', $settings['format_tanggal'] ?? 'd F Y') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Logo Aplikasi</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-sm">
                    @if (! empty($settings['app_logo']))<img src="{{ Storage::url($settings['app_logo']) }}" class="mt-2 h-12">@endif
                </div>
            </div>
            <div class="mt-6">
                <button class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan</button>
            </div>
        </form>
    </x-card>
@endsection

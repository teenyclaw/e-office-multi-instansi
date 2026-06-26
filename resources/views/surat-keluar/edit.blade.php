@extends('layouts.admin')

@section('title', 'Edit Surat Keluar')
@section('breadcrumb')<li>/</li><li><a href="{{ route('surat-keluar.index') }}" class="hover:text-brand-600">Surat Keluar</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Edit</li>@endsection

@section('content')
    <x-card title="Edit Surat Keluar">
        <form method="POST" action="{{ route('surat-keluar.update', $suratKeluar) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('surat-keluar._form')
            <div class="mt-6 flex gap-2">
                <button class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Perubahan</button>
                <a href="{{ route('surat-keluar.show', $suratKeluar) }}" class="rounded-lg border border-gray-300 px-5 py-2 text-sm dark:border-gray-600">Batal</a>
            </div>
        </form>
    </x-card>
@endsection

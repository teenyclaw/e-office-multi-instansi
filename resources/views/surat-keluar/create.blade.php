@extends('layouts.admin')

@section('title', 'Buat Surat Keluar')
@section('breadcrumb')<li>/</li><li><a href="{{ route('surat-keluar.index') }}" class="hover:text-brand-600">Surat Keluar</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Buat</li>@endsection

@section('content')
    <x-card title="Form Surat Keluar (Draft)">
        <form method="POST" action="{{ route('surat-keluar.store') }}" enctype="multipart/form-data">
            @csrf
            @include('surat-keluar._form')
            <div class="mt-6 flex gap-2">
                <button class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Draft</button>
                <a href="{{ route('surat-keluar.index') }}" class="rounded-lg border border-gray-300 px-5 py-2 text-sm dark:border-gray-600">Batal</a>
            </div>
        </form>
    </x-card>
@endsection

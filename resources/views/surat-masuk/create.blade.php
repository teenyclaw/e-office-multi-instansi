@extends('layouts.admin')

@section('title', 'Catat Surat Masuk')
@section('breadcrumb')<li>/</li><li><a href="{{ route('surat-masuk.index') }}" class="hover:text-brand-600">Surat Masuk</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Catat</li>@endsection

@section('content')
    <x-card title="Form Surat Masuk">
        <form method="POST" action="{{ route('surat-masuk.store') }}" enctype="multipart/form-data">
            @csrf
            @include('surat-masuk._form')
            <div class="mt-6 flex gap-2">
                <button class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan</button>
                <a href="{{ route('surat-masuk.index') }}" class="rounded-lg border border-gray-300 px-5 py-2 text-sm dark:border-gray-600">Batal</a>
            </div>
        </form>
    </x-card>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Template')
@section('breadcrumb')<li>/</li><li><a href="{{ route('template.index') }}" class="hover:text-brand-600">Template</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Tambah</li>@endsection

@section('content')
    <x-card title="Form Template Baru">
        <form method="POST" action="{{ route('template.store') }}">
            @csrf
            @include('template._form')
            <div class="mt-6 flex gap-2">
                <button class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan</button>
                <a href="{{ route('template.index') }}" class="rounded-lg border border-gray-300 px-5 py-2 text-sm dark:border-gray-600">Batal</a>
            </div>
        </form>
    </x-card>
@endsection

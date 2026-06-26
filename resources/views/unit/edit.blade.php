@extends('layouts.admin')

@section('title', 'Edit Unit')
@section('breadcrumb')<li>/</li><li><a href="{{ route('unit.index') }}" class="hover:text-brand-600">Struktur Organisasi</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Edit</li>@endsection

@section('content')
    <x-card title="Edit Unit: {{ $unit->nama }}">
        <form method="POST" action="{{ route('unit.update', $unit) }}">
            @csrf @method('PUT')
            @include('unit._form')
            <div class="mt-6 flex gap-2">
                <button class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Perubahan</button>
                <a href="{{ route('unit.index') }}" class="rounded-lg border border-gray-300 px-5 py-2 text-sm dark:border-gray-600">Batal</a>
            </div>
        </form>
    </x-card>
@endsection

@extends('layouts.admin')

@section('title', 'Atur Permission')
@section('breadcrumb')<li>/</li><li><a href="{{ route('roles.index') }}" class="hover:text-brand-600">Role</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">{{ $role->name }}</li>@endsection

@section('content')
    <x-card title="Role: {{ $role->name }}">
        <form method="POST" action="{{ route('roles.update', $role) }}">
            @csrf @method('PUT')
            @include('roles._form')
            <div class="mt-6 flex gap-2">
                <button class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Perubahan</button>
                <a href="{{ route('roles.index') }}" class="rounded-lg border border-gray-300 px-5 py-2 text-sm dark:border-gray-600">Batal</a>
            </div>
        </form>
    </x-card>
@endsection

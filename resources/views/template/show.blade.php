@extends('layouts.admin')

@section('title', 'Pratinjau Template')
@section('breadcrumb')<li>/</li><li><a href="{{ route('template.index') }}" class="hover:text-brand-600">Template</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Pratinjau</li>@endsection

@section('content')
    <x-card title="Pratinjau: {{ $template->nama }}">
        <div class="rounded-lg border border-gray-200 bg-white p-8 text-black dark:border-gray-700">
            {!! $template->kop !!}
            <hr class="my-4">
            {!! str_replace('{isi_surat}', '<em>[Isi surat akan tampil di sini]</em>', $template->body ?? '') !!}
            <div class="mt-8">{!! $template->footer !!}</div>
        </div>
        <div class="mt-4">
            <a href="{{ route('template.index') }}" class="rounded-lg border border-gray-300 px-5 py-2 text-sm dark:border-gray-600">Kembali</a>
        </div>
    </x-card>
@endsection

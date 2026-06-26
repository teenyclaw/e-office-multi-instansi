@extends('layouts.admin')

@section('title', 'Template Surat')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Template Surat</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Daftar Template</x-slot:title>
        <x-slot:actions>
            @can('template.create')
                <a href="{{ route('template.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Tambah Template</a>
            @endcan
        </x-slot:actions>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr><th class="px-3 py-2">Nama</th><th class="px-3 py-2">Format Penomoran</th><th class="px-3 py-2">Status</th><th class="px-3 py-2 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($templates as $t)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-medium">{{ $t->nama }}</td>
                            <td class="px-3 py-2 font-mono text-xs text-gray-500">{{ $t->penomoran_format ?? '-' }}</td>
                            <td class="px-3 py-2"><x-badge :color="$t->is_active ? 'green' : 'red'">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge></td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('template.show', $t) }}" class="text-brand-600 hover:underline">Pratinjau</a>
                                    @can('template.update')<a href="{{ route('template.edit', $t) }}" class="text-amber-600 hover:underline">Edit</a>@endcan
                                    @can('template.delete')<form method="POST" action="{{ route('template.destroy', $t) }}" onsubmit="return confirm('Hapus template ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form>@endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-8 text-center text-gray-400">Belum ada template</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $templates->links() }}</div>
    </x-card>
@endsection

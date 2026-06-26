@extends('layouts.admin')

@section('title', 'Backup Database')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Backup Database</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Backup Database</x-slot:title>
        <x-slot:actions>
            <form method="POST" action="{{ route('backup.create') }}">
                @csrf <button class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Buat Backup Sekarang</button>
            </form>
        </x-slot:actions>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                    <tr><th class="px-3 py-2">Nama File</th><th class="px-3 py-2">Ukuran (KB)</th><th class="px-3 py-2">Tanggal</th><th class="px-3 py-2 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($files as $f)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-3 py-2 font-mono text-xs">{{ $f['name'] }}</td>
                            <td class="px-3 py-2">{{ $f['size'] }}</td>
                            <td class="px-3 py-2">{{ $f['date'] }}</td>
                            <td class="px-3 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('backup.download', $f['name']) }}" class="text-brand-600 hover:underline">Unduh</a>
                                    <form method="POST" action="{{ route('backup.destroy', $f['name']) }}" onsubmit="return confirm('Hapus file backup ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-8 text-center text-gray-400">Belum ada backup</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection

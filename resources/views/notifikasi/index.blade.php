@extends('layouts.admin')

@section('title', 'Notifikasi')
@section('breadcrumb')<li>/</li><li class="text-gray-700 dark:text-gray-300">Notifikasi</li>@endsection

@section('content')
    <x-card>
        <x-slot:title>Semua Notifikasi</x-slot:title>
        <x-slot:actions>
            <form method="POST" action="{{ route('notifikasi.read-all') }}">
                @csrf <button class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm dark:border-gray-600">Tandai semua dibaca</button>
            </form>
        </x-slot:actions>

        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse ($notifikasi as $notif)
                <div class="flex items-start gap-3 py-3 {{ $notif->read_at ? '' : 'bg-brand-50/40 dark:bg-brand-900/10' }}">
                    <div class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notif->read_at ? 'bg-gray-300' : 'bg-brand-500' }}"></div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">{{ $notif->data['title'] ?? 'Notifikasi' }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $notif->data['message'] ?? '' }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                    <form method="POST" action="{{ route('notifikasi.read', $notif->id) }}">
                        @csrf <button class="text-sm text-brand-600 hover:underline">Buka</button>
                    </form>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-400">Tidak ada notifikasi</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $notifikasi->links() }}</div>
    </x-card>
@endsection

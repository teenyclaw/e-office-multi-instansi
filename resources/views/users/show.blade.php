@extends('layouts.admin')

@section('title', 'Detail Pengguna')
@section('breadcrumb')<li>/</li><li><a href="{{ route('users.index') }}" class="hover:text-brand-600">Pengguna</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Detail</li>@endsection

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-card title="Profil">
            <dl class="space-y-3 text-sm">
                <div><dt class="text-xs text-gray-400">Nama</dt><dd class="font-medium">{{ $user->name }}</dd></div>
                <div><dt class="text-xs text-gray-400">Email</dt><dd>{{ $user->email }}</dd></div>
                <div><dt class="text-xs text-gray-400">NIP</dt><dd>{{ $user->nip ?? '-' }}</dd></div>
                <div><dt class="text-xs text-gray-400">Jabatan</dt><dd>{{ $user->jabatan ?? '-' }}</dd></div>
                <div><dt class="text-xs text-gray-400">Unit</dt><dd>{{ $user->unit?->nama ?? '-' }}</dd></div>
                <div><dt class="text-xs text-gray-400">Role</dt><dd>{{ $user->getRoleNames()->first() ?? '-' }}</dd></div>
                <div><dt class="text-xs text-gray-400">Status</dt><dd><x-badge :color="$user->is_active ? 'green' : 'red'">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge></dd></div>
            </dl>

            <div class="mt-4 flex flex-wrap gap-2">
                @can('user.reset-password')
                    <form method="POST" action="{{ route('users.reset-password', $user) }}" onsubmit="return confirm('Reset password pengguna ini?')">
                        @csrf <button class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs text-white hover:bg-amber-600">Reset Password</button>
                    </form>
                @endcan
                @can('user.update')
                    <form method="POST" action="{{ route('users.toggle-active', $user) }}">
                        @csrf <button class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs dark:border-gray-600">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>
                @endcan
            </div>
        </x-card>

        <div class="lg:col-span-2">
            <x-card title="Riwayat Login">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-700">
                            <tr><th class="px-3 py-2">Waktu</th><th class="px-3 py-2">IP</th><th class="px-3 py-2">Perangkat</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse ($user->loginHistories->sortByDesc('login_at')->take(15) as $log)
                                <tr><td class="px-3 py-2">{{ $log->login_at?->format('d M Y H:i') }}</td><td class="px-3 py-2">{{ $log->ip_address }}</td><td class="px-3 py-2 text-xs text-gray-500 truncate max-w-xs">{{ $log->user_agent }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="px-3 py-6 text-center text-gray-400">Belum ada riwayat login</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>
@endsection

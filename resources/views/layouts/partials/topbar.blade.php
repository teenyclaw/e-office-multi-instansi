@php
    $user = auth()->user();
    $notifications = $user ? $user->unreadNotifications()->latest()->take(6)->get() : collect();
    $notifCount = $user ? $user->unreadNotifications()->count() : 0;
    $instansiAktif = null;
    if ($user && $user->isSuperAdmin()) {
        $instansiList = \App\Models\Instansi::orderBy('nama')->get();
        $aktifId = session('active_instansi_id');
        $instansiAktif = $aktifId ? $instansiList->firstWhere('id', $aktifId) : null;
    } else {
        $instansiAktif = $user?->instansi;
    }
@endphp

<header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-gray-200 bg-white px-4 dark:border-gray-700 dark:bg-gray-800 sm:px-6">
    <button @click="sidebarOpen = true" class="lg:hidden rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <h1 class="text-lg font-semibold text-gray-800 dark:text-gray-100">@yield('title', 'Dashboard')</h1>

    <div class="ml-auto flex items-center gap-2">
        {{-- Instansi switcher (Super Admin) --}}
        @if ($user && $user->isSuperAdmin())
            <div x-data="{ open: false }" class="relative hidden sm:block">
                <button @click="open = !open" class="flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-1.5 text-sm dark:border-gray-600">
                    <span class="max-w-[160px] truncate">{{ $instansiAktif?->nama ?? 'Semua Instansi' }}</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" @click.outside="open = false" x-transition style="display:none"
                     class="absolute right-0 mt-2 w-60 rounded-lg border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-800 max-h-80 overflow-y-auto">
                    <form method="POST" action="{{ route('instansi.switch') }}">
                        @csrf
                        <button name="instansi_id" value="" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Semua Instansi</button>
                        @foreach ($instansiList as $ins)
                            <button name="instansi_id" value="{{ $ins->id }}" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700">{{ $ins->nama }}</button>
                        @endforeach
                    </form>
                </div>
            </div>
        @endif

        {{-- Dark mode toggle --}}
        <button onclick="(function(){const d=document.documentElement.classList.toggle('dark');localStorage.theme=d?'dark':'light';})()"
                class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700" title="Ganti tema">
            <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </button>

        {{-- Notifications --}}
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="relative rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                @if ($notifCount)
                    <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-xs text-white">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
                @endif
            </button>
            <div x-show="open" @click.outside="open = false" x-transition style="display:none"
                 class="absolute right-0 mt-2 w-80 rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-100 px-4 py-2 text-sm font-semibold dark:border-gray-700">Notifikasi</div>
                <div class="max-h-80 overflow-y-auto">
                    @forelse ($notifications as $notif)
                        <a href="{{ $notif->data['url'] ?? route('notifikasi.index') }}" class="block border-b border-gray-50 px-4 py-3 text-sm hover:bg-gray-50 dark:border-gray-700/50 dark:hover:bg-gray-700/50">
                            <p class="font-medium">{{ $notif->data['title'] ?? 'Notifikasi' }}</p>
                            <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">{{ $notif->data['message'] ?? '' }}</p>
                            <p class="text-gray-400 text-xs mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                        </a>
                    @empty
                        <p class="px-4 py-6 text-center text-sm text-gray-400">Tidak ada notifikasi baru</p>
                    @endforelse
                </div>
                <a href="{{ route('notifikasi.index') }}" class="block px-4 py-2 text-center text-sm text-brand-600 hover:underline">Lihat semua</a>
            </div>
        </div>

        {{-- User dropdown --}}
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-2 rounded-lg p-1.5 hover:bg-gray-100 dark:hover:bg-gray-700">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-sm font-semibold text-white">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>
                <div class="hidden text-left sm:block">
                    <p class="text-sm font-medium leading-tight">{{ $user->name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->isSuperAdmin() ? 'Super Admin' : ($user->getRoleNames()->first() ?? $user->jabatan) }}</p>
                </div>
            </button>
            <div x-show="open" @click.outside="open = false" x-transition style="display:none"
                 class="absolute right-0 mt-2 w-48 rounded-lg border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-800">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Profil Saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</header>

@php
    $user = auth()->user();
    $isSuper = $user?->isSuperAdmin();
    $disposisiBadge = null;
    if ($user && ! $isSuper) {
        $disposisiBadge = \App\Models\Disposisi::where('to_user_id', $user->id)
            ->where('status_tindak_lanjut', 'menunggu')->count() ?: null;
    }
@endphp

<aside
    :class="[
        collapsed ? 'lg:w-20' : 'lg:w-64',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
    ]"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-gray-900 text-white transition-all duration-200 flex flex-col">

    <div class="flex h-16 items-center gap-2 border-b border-gray-800 px-4">
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-600 font-bold">E</div>
        <span x-show="!collapsed" class="text-lg font-semibold truncate">{{ config('app.name') }}</span>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        <x-nav-item :href="route('dashboard')" icon="dashboard" label="Dashboard" :active="request()->routeIs('dashboard')" />

        @can('surat-masuk.view')
            <x-nav-item :href="route('surat-masuk.index')" icon="inbox" label="Surat Masuk" :active="request()->routeIs('surat-masuk.*')" />
        @endcan
        @can('surat-keluar.view')
            <x-nav-item :href="route('surat-keluar.index')" icon="outbox" label="Surat Keluar" :active="request()->routeIs('surat-keluar.*')" />
        @endcan
        @can('disposisi.view')
            <x-nav-item :href="route('disposisi.index')" icon="share" label="Disposisi" :active="request()->routeIs('disposisi.*')" :badge="$disposisiBadge" />
        @endcan
        @can('arsip.view')
            <x-nav-item :href="route('arsip.index')" icon="archive" label="Arsip Digital" :active="request()->routeIs('arsip.*')" />
        @endcan

        <p x-show="!collapsed" class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">Master</p>
        @can('kategori.view')
            <x-nav-item :href="route('kategori.index')" icon="tag" label="Kategori Surat" :active="request()->routeIs('kategori.*')" />
        @endcan
        @can('template.view')
            <x-nav-item :href="route('template.index')" icon="template" label="Template Surat" :active="request()->routeIs('template.*')" />
        @endcan
        @can('unit.view')
            <x-nav-item :href="route('unit.index')" icon="sitemap" label="Struktur Organisasi" :active="request()->routeIs('unit.*')" />
        @endcan
        @can('user.view')
            <x-nav-item :href="route('users.index')" icon="users" label="Manajemen Pengguna" :active="request()->routeIs('users.*')" />
        @endcan
        @can('role.view')
            <x-nav-item :href="route('roles.index')" icon="shield" label="Role & Permission" :active="request()->routeIs('roles.*')" />
        @endcan

        <p x-show="!collapsed" class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">Lainnya</p>
        @can('laporan.view')
            <x-nav-item :href="route('laporan.index')" icon="report" label="Laporan" :active="request()->routeIs('laporan.*')" />
        @endcan
        <x-nav-item :href="route('notifikasi.index')" icon="bell" label="Notifikasi" :active="request()->routeIs('notifikasi.*')" />
        @can('pengaturan.view')
            <x-nav-item :href="route('pengaturan.edit')" icon="cog" label="Pengaturan Instansi" :active="request()->routeIs('pengaturan.*')" />
        @endcan

        @if ($isSuper)
            <p x-show="!collapsed" class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">Super Admin</p>
            <x-nav-item :href="route('instansi.index')" icon="building" label="Instansi" :active="request()->routeIs('instansi.*')" />
            <x-nav-item :href="route('pengaturan.aplikasi')" icon="cog" label="Pengaturan Aplikasi" :active="request()->routeIs('pengaturan.aplikasi')" />
            <x-nav-item :href="route('backup.index')" icon="database" label="Backup Database" :active="request()->routeIs('backup.*')" />
        @endif
    </nav>

    <div class="border-t border-gray-800 p-3">
        <button @click="collapsed = !collapsed; localStorage.sidebarCollapsed = collapsed ? '1' : '0'"
                class="hidden lg:flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-300 hover:bg-gray-700/60">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
            <span x-show="!collapsed">Ciutkan</span>
        </button>
    </div>
</aside>

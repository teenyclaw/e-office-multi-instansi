<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>

    <script>
        // Apply theme before paint to avoid flash.
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="h-full font-sans antialiased bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
<div x-data="{ sidebarOpen: false, collapsed: (localStorage.sidebarCollapsed === '1') }" class="min-h-full">

    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-black/50 lg:hidden" @click="sidebarOpen = false" style="display:none"></div>

    @include('layouts.partials.sidebar')

    <div :class="collapsed ? 'lg:pl-20' : 'lg:pl-64'" class="flex flex-col min-h-screen transition-all duration-200">
        @include('layouts.partials.topbar')

        <main class="flex-1 p-4 sm:p-6">
            {{-- Breadcrumb --}}
            @hasSection('breadcrumb')
                <nav class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                    <ol class="flex items-center gap-2">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-brand-600">Dashboard</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif

            {{-- Flash messages --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mb-4 rounded-lg bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-700 dark:text-green-300">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-6 py-4 text-center text-xs text-gray-400 dark:text-gray-500">
            {{ config('app.name') }} &copy; {{ date('Y') }} - Sistem Informasi Surat Menyurat
        </footer>
    </div>
</div>
@stack('scripts')
</body>
</html>

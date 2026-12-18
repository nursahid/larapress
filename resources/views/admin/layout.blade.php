<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config_db('site_name', 'LaraPress') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.__LP_FLASH__ = {
            success: @json(session('success')),
            error: @json(session('error')),
            warning: @json(session('warning'))
        };
    </script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex">
    {{-- Sidebar --}}
    <aside class="w-64 shrink-0 bg-slate-950 text-slate-300 hidden md:flex flex-col border-r border-slate-800">
        <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-white font-bold">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-white">
                    <i class="fa-solid fa-feather-pointed text-xs"></i>
                </span>
                <span class="font-serif text-base tracking-tight">{{ config_db('site_name', 'LaraPress') }}</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" title="Lihat Website" class="text-slate-400 hover:text-white text-xs">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
            @php
                $nav = [
                    ['route' => 'admin.dashboard', 'icon' => 'fa-solid fa-gauge-high', 'label' => 'Dashboard', 'match' => 'admin.dashboard'],
                    ['route' => 'admin.blogs.index', 'icon' => 'fa-solid fa-newspaper', 'label' => 'Artikel Blog', 'match' => 'admin.blogs.*'],
                    ['route' => 'admin.taxonomy.index', 'icon' => 'fa-solid fa-folder-tree', 'label' => 'Kategori & Tag', 'match' => 'admin.taxonomy.*'],
                    ['route' => 'admin.comments.index', 'icon' => 'fa-solid fa-comments', 'label' => 'Komentar', 'match' => 'admin.comments.*'],
                    ['route' => 'admin.pages.index', 'icon' => 'fa-solid fa-file-lines', 'label' => 'Halaman Statis', 'match' => 'admin.pages.*'],
                    ['route' => 'admin.files.index', 'icon' => 'fa-solid fa-photo-film', 'label' => 'File Manager', 'match' => 'admin.files.*'],
                    ['route' => 'admin.themes.index', 'icon' => 'fa-solid fa-palette', 'label' => 'Tema Editorial', 'match' => 'admin.themes.*'],
                    ['route' => 'admin.plugins.index', 'icon' => 'fa-solid fa-plug', 'label' => 'Plugins', 'match' => 'admin.plugins.*'],
                    ['route' => 'admin.menus.index', 'icon' => 'fa-solid fa-bars', 'label' => 'Menu Navigasi', 'match' => 'admin.menus.*'],
                    ['route' => 'admin.users.index', 'icon' => 'fa-solid fa-users', 'label' => 'Pengguna & Penulis', 'match' => 'admin.users.*'],
                    ['route' => 'admin.config.index', 'icon' => 'fa-solid fa-sliders', 'label' => 'Pengaturan Situs', 'match' => 'admin.config.*'],
                ];
            @endphp

            @foreach($nav as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition {{ $active ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <i class="{{ $item['icon'] }} w-4 text-center text-xs {{ $active ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            {!! render_action('admin_sidebar_menu') !!}
        </nav>

        <div class="border-t border-slate-800 p-4 flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="truncate text-xs font-semibold text-white">{{ auth()->user()->fullname }}</p>
                <p class="truncate text-[11px] text-slate-400 uppercase">{{ auth()->user()->role }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="rounded-lg p-2 text-slate-400 hover:bg-slate-800 hover:text-rose-400 transition">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
            <h1 class="text-lg font-bold text-slate-900">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-700 transition">
                    <i class="fa-solid fa-plus"></i><span>Tulis Artikel</span>
                </a>
            </div>
        </header>

        <main class="flex-1 p-6 max-w-7xl w-full mx-auto">
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <i class="fa-solid fa-circle-exclamation mr-1.5"></i>{{ $errors->first() }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>

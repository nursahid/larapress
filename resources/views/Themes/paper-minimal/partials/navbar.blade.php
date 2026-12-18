@php
    $headerMenus = menu_items('header-main');
    $siteName = config_db('site_name', 'LaraPress');
@endphp
<header class="border-b border-slate-100 bg-white">
    <div class="mx-auto flex max-w-3xl items-center justify-between px-4 sm:px-6 h-16">
        <a href="{{ route('home') }}" class="font-serif text-xl font-bold tracking-tight text-slate-900 flex items-center gap-2">
            <i class="fa-solid fa-feather text-sm text-slate-500"></i><span>{{ $siteName }}</span>
        </a>
        <nav class="flex items-center gap-4 text-sm text-slate-600">
            @foreach($headerMenus->take(4) as $item)
                <a href="{{ $item->url }}" class="hover:text-slate-950 transition">{{ $item->title }}</a>
            @endforeach
            @auth
                <a href="{{ in_array(auth()->user()->role, ['superadmin','admin','editor','author'], true) ? route('admin.dashboard') : route('profile') }}" class="text-xs font-semibold text-slate-900 underline">Admin</a>
            @else
                <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-900 underline">Masuk</a>
            @endauth
        </nav>
    </div>
</header>

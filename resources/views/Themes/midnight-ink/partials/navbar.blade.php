@php
    $headerMenus = menu_items('header-main');
    $siteName = config_db('site_name', 'LaraPress');
@endphp
<header class="sticky top-0 z-40 border-b border-slate-800/90 bg-[#0B1120]/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8 h-16">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-950 transition">
                <i class="fa-solid fa-terminal text-sm"></i>
            </span>
            <span class="font-mono text-base font-bold tracking-tight text-white">{{ $siteName }}<span class="text-emerald-400">_</span></span>
        </a>

        <nav class="hidden md:flex items-center gap-1">
            @foreach($headerMenus as $item)
                <a href="{{ $item->url }}" target="{{ $item->target }}"
                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800/80 hover:text-emerald-400 transition">
                    @if($item->icon)<i class="{{ $item->icon }} text-xs text-emerald-500/70"></i>@endif
                    <span>{{ $item->title }}</span>
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <form action="{{ route('blog.index') }}" method="GET" class="hidden sm:flex items-center relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 text-xs text-slate-500"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="grep artikel..."
                       class="w-44 lg:w-56 rounded-lg border border-slate-800 bg-slate-900 pl-8 pr-3 py-1.5 text-sm font-mono text-slate-100 placeholder:text-slate-500 focus:border-emerald-500 focus:outline-none">
            </form>
            @auth
                <a href="{{ in_array(auth()->user()->role, ['superadmin','admin','editor','author'], true) ? route('admin.dashboard') : route('profile') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-bold text-slate-950 hover:bg-emerald-400 transition">
                    <i class="fa-solid fa-gauge-high"></i><span>{{ in_array(auth()->user()->role, ['superadmin','admin','editor','author'], true) ? 'Console' : auth()->user()->username }}</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-700 px-3 py-1.5 text-xs font-semibold text-slate-200 hover:border-emerald-500 hover:text-emerald-400 transition">
                    <i class="fa-solid fa-right-to-bracket"></i><span>Login</span>
                </a>
            @endauth
        </div>
    </div>
</header>

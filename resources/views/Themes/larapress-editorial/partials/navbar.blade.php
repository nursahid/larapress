@php
    $headerMenus = menu_items('header-main');
    $siteName = config_db('site_name', 'LaraPress');
@endphp
<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8 h-16">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-white shadow-sm group-hover:bg-blue-600 transition">
                <i class="fa-solid fa-feather-pointed text-sm"></i>
            </span>
            <div class="leading-tight">
                <span class="block font-serif text-lg font-bold tracking-tight text-slate-900">{{ $siteName }}</span>
                <span class="hidden sm:block text-[11px] text-slate-500">Editorial CMS</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi Utama">
            @foreach($headerMenus as $item)
                <a href="{{ $item->url }}" target="{{ $item->target }}"
                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-950 transition">
                    @if($item->icon)
                        <i class="{{ $item->icon }} text-xs text-slate-400"></i>
                    @endif
                    <span>{{ $item->title }}</span>
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <form action="{{ route('blog.index') }}" method="GET" class="hidden sm:flex items-center relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 text-xs text-slate-400"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari artikel..."
                       class="w-44 lg:w-56 rounded-full border border-slate-200 bg-slate-50 pl-8 pr-3 py-1.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:outline-none">
            </form>

            @auth
                @if(in_array(auth()->user()->role, ['superadmin', 'admin', 'editor', 'author'], true))
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-600 transition">
                        <i class="fa-solid fa-gauge-high"></i><span>Admin</span>
                    </a>
                @else
                    <a href="{{ route('profile') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                        <i class="fa-solid fa-user"></i><span>{{ auth()->user()->username }}</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa-solid fa-right-to-bracket"></i><span>Masuk</span>
                </a>
            @endauth
        </div>
    </div>
</header>

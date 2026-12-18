@php
    $footerMenus = menu_items('footer-links');
    $siteName = config_db('site_name', 'LaraPress');
@endphp
<footer class="mt-16 border-t border-slate-800/90 bg-slate-950/60">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
        <p class="font-mono">&copy; {{ date('Y') }} {{ $siteName }} &middot; Theme: <span class="text-emerald-400">midnight-ink</span></p>
        <div class="flex flex-wrap gap-4">
            @foreach($footerMenus as $item)
                <a href="{{ $item->url }}" class="hover:text-emerald-400 transition">{{ $item->title }}</a>
            @endforeach
        </div>
    </div>
</footer>

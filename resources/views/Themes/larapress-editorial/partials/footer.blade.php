@php
    $footerMenus = menu_items('footer-links');
    $siteName = config_db('site_name', 'LaraPress');
    $siteTagline = config_db('site_tagline', 'Publikasi Teknologi, Tutorial & Catatan Kode Modern');
@endphp
<footer class="mt-16 border-t border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900 text-white">
                        <i class="fa-solid fa-feather-pointed text-xs"></i>
                    </span>
                    <span class="font-serif text-lg font-bold text-slate-900">{{ $siteName }}</span>
                </div>
                <p class="mt-2 max-w-md text-sm text-slate-500">{{ $siteTagline }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-600">
                @foreach($footerMenus as $item)
                    <a href="{{ $item->url }}" target="{{ $item->target }}" class="inline-flex items-center gap-1.5 hover:text-blue-600 transition">
                        @if($item->icon)
                            <i class="{{ $item->icon }} text-xs text-slate-400"></i>
                        @endif
                        <span>{{ $item->title }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="mt-8 border-t border-slate-100 pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. Ditenagai oleh LaraPress Blog &amp; Editorial CMS.</p>
            <p>Tema aktif: <span class="font-medium text-slate-600">{{ active_theme() }}</span></p>
        </div>
    </div>
</footer>

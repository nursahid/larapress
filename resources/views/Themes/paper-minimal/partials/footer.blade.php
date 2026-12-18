@php $siteName = config_db('site_name', 'LaraPress'); @endphp
<footer class="mt-20 border-t border-slate-100 py-10">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
        <span>&copy; {{ date('Y') }} {{ $siteName }} &middot; Paper Minimal</span>
        <div class="flex gap-4">
            @foreach(menu_items('footer-links') as $item)
                <a href="{{ $item->url }}" class="hover:text-slate-700">{{ $item->title }}</a>
            @endforeach
        </div>
    </div>
</footer>

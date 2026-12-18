<aside class="space-y-8">
    {{-- Popular Posts --}}
    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
        <h3 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 mb-5">
            <i class="fa-solid fa-fire text-amber-500"></i>
            <span>Artikel Populer</span>
        </h3>
        <div class="space-y-4">
            @foreach($popularPosts ?? [] as $idx => $pop)
                <a href="{{ route('blog.show', $pop->slug) }}" class="group flex items-start gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-100 font-mono text-xs font-bold text-slate-500 group-hover:bg-blue-600 group-hover:text-white transition">
                        0{{ $idx + 1 }}
                    </span>
                    <div class="min-w-0">
                        <h4 class="text-sm font-semibold text-slate-900 leading-snug group-hover:text-blue-600 transition line-clamp-2">
                            {{ $pop->title }}
                        </h4>
                        <p class="mt-1 text-xs text-slate-400">
                            <i class="fa-regular fa-eye mr-1"></i>{{ number_format($pop->viewers) }} &middot; {{ $pop->read_time }} mnt baca
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Categories --}}
    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
        <h3 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">
            <i class="fa-solid fa-folder-open text-blue-600"></i>
            <span>Kategori</span>
        </h3>
        <ul class="space-y-2">
            @foreach($categories ?? [] as $cat)
                <li>
                    <a href="{{ route('blog.category', $cat->category_slug) }}"
                       class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition">
                        <span>{{ $cat->category_name }}</span>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500">{{ $cat->blogs_count ?? 0 }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Tag Cloud --}}
    @if(!empty($tagCloud) && count($tagCloud))
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <h3 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">
                <i class="fa-solid fa-tags text-emerald-600"></i>
                <span>Tag Populer</span>
            </h3>
            <div class="flex flex-wrap gap-2">
                @foreach($tagCloud as $t)
                    <a href="{{ route('blog.tag', $t->tag_slug) }}"
                       class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600 hover:border-blue-500 hover:bg-blue-50 hover:text-blue-700 transition">
                        #{{ $t->tag_name }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {!! render_action('sidebar_widgets') !!}
</aside>

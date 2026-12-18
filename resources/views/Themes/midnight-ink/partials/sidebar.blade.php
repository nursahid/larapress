<aside class="space-y-6">
    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
        <h3 class="flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-wider text-emerald-400 mb-4">
            <i class="fa-solid fa-bolt"></i><span>Trending Docs</span>
        </h3>
        <div class="space-y-4">
            @foreach($popularPosts ?? [] as $idx => $pop)
                <a href="{{ route('blog.show', $pop->slug) }}" class="group flex items-start gap-3">
                    <span class="font-mono text-xs font-bold text-emerald-500/80 pt-0.5">0{{ $idx + 1 }}.</span>
                    <div class="min-w-0">
                        <h4 class="text-sm font-semibold text-slate-200 group-hover:text-emerald-400 transition line-clamp-2">{{ $pop->title }}</h4>
                        <p class="mt-1 font-mono text-[11px] text-slate-500">{{ number_format($pop->viewers) }} views &middot; {{ $pop->read_time }}m</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
        <h3 class="flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-wider text-cyan-400 mb-4">
            <i class="fa-solid fa-tags"></i><span>Tags</span>
        </h3>
        <div class="flex flex-wrap gap-2">
            @foreach($tagCloud ?? [] as $t)
                <a href="{{ route('blog.tag', $t->tag_slug) }}"
                   class="rounded-md border border-slate-800 bg-slate-950 px-2.5 py-1 font-mono text-xs text-slate-300 hover:border-emerald-500 hover:text-emerald-400 transition">
                    #{{ $t->tag_name }}
                </a>
            @endforeach
        </div>
    </div>
    {!! render_action('sidebar_widgets') !!}
</aside>

@extends('Themes.midnight-ink.layout')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
    @if($featured->isNotEmpty() && empty($activeCategorySlug))
        @php $lead = $featured->first(); @endphp
        <section class="mb-10 rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 to-slate-950 p-6 sm:p-10 shadow-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 font-mono text-xs text-emerald-400 mb-4">
                        <i class="fa-solid fa-star text-[10px]"></i><span>FEATURED ENGINEERING POST</span>
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-white leading-tight">
                        <a href="{{ route('blog.show', $lead->slug) }}" class="hover:text-emerald-400 transition">{{ $lead->title }}</a>
                    </h1>
                    <p class="mt-4 text-slate-400 leading-relaxed">{{ $lead->excerpt(200) }}</p>
                    <div class="mt-6 flex flex-wrap items-center gap-4 font-mono text-xs text-slate-400">
                        <span><i class="fa-regular fa-clock text-emerald-400 mr-1"></i>{{ $lead->read_time }} min read</span>
                        <span><i class="fa-regular fa-calendar text-emerald-400 mr-1"></i>{{ optional($lead->published_at ?? $lead->created_at)->format('Y-m-d') }}</span>
                        <a href="{{ route('blog.show', $lead->slug) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500 px-4 py-2 font-sans text-xs font-bold text-slate-950 hover:bg-emerald-400 transition">
                            <span>Baca Artikel</span><i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <img src="{{ $lead->coverUrl() }}" alt="{{ $lead->title }}" class="w-full aspect-[16/10] object-cover rounded-xl border border-slate-800">
                </div>
            </div>
        </section>
    @endif

    <div class="mb-8 flex items-center gap-2 overflow-x-auto pb-2">
        <a href="{{ route('home') }}" class="shrink-0 rounded-lg px-3.5 py-1.5 font-mono text-xs font-semibold transition {{ empty($activeCategorySlug) ? 'bg-emerald-500 text-slate-950' : 'border border-slate-800 bg-slate-900 text-slate-300 hover:border-emerald-500/50' }}">all</a>
        @foreach($categories as $cat)
            <a href="{{ route('home', ['category' => $cat->category_slug]) }}" class="shrink-0 rounded-lg px-3.5 py-1.5 font-mono text-xs font-semibold transition {{ $activeCategorySlug === $cat->category_slug ? 'bg-emerald-500 text-slate-950' : 'border border-slate-800 bg-slate-900 text-slate-300 hover:border-emerald-500/50' }}">{{ $cat->category_slug }}</a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-5">
            @forelse($posts as $post)
                <article class="group rounded-2xl border border-slate-800 bg-slate-900/60 p-6 hover:border-emerald-500/50 transition">
                    <div class="flex flex-wrap items-center gap-2 font-mono text-xs mb-2">
                        @if($post->categories->first())
                            <span class="text-emerald-400">{{ $post->categories->first()->category_name }}</span>
                        @endif
                        @if($post->difficulty_level)
                            <span class="rounded bg-slate-800 px-2 py-0.5 text-[10px] uppercase text-cyan-300">{{ $post->difficulty_level }}</span>
                        @endif
                        <span class="text-slate-500">&middot; {{ $post->read_time }} min</span>
                    </div>
                    <h2 class="text-xl font-bold text-white group-hover:text-emerald-400 transition">
                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-slate-400 line-clamp-2">{{ $post->excerpt(160) }}</p>
                    <div class="mt-4 flex items-center justify-between font-mono text-xs text-slate-500">
                        <span>{{ $post->user?->fullname ?: $post->author }}</span>
                        <span>{{ optional($post->published_at ?? $post->created_at)->format('Y-m-d') }}</span>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-800 p-10 text-center text-slate-500 font-mono">0 articles found.</div>
            @endforelse
            <div class="mt-6">{{ $posts->links() }}</div>
        </div>
        <div class="lg:col-span-4">@include(theme_part('sidebar'))</div>
    </div>
</div>
@endsection

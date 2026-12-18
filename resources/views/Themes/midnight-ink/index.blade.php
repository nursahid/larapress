@extends('Themes.midnight-ink.layout')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8 rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-white">{{ $archiveTitle }}</h1>
        <p class="mt-2 text-sm text-slate-400">{{ $archiveSubtitle }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-5">
            @forelse($posts as $post)
                <article class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6 hover:border-emerald-500/50 transition">
                    <div class="font-mono text-xs text-emerald-400 mb-2">{{ $post->categories->first()?->category_name ?? 'Artikel' }} &middot; {{ $post->read_time }} min</div>
                    <h2 class="text-xl font-bold text-white hover:text-emerald-400"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                    <p class="mt-2 text-sm text-slate-400">{{ $post->excerpt(160) }}</p>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-800 p-10 text-center font-mono text-slate-500">Tidak ada artikel.</div>
            @endforelse
            <div class="mt-6">{{ $posts->links() }}</div>
        </div>
        <div class="lg:col-span-4">@include(theme_part('sidebar'))</div>
    </div>
</div>
@endsection

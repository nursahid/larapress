@extends('Themes.midnight-ink.layout')

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-8 mb-8 flex items-center gap-6">
        <img src="{{ $author->avatarUrl() }}" alt="{{ $author->fullname }}" class="h-16 w-16 rounded-full border border-emerald-500/40">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $author->fullname }}</h1>
            <p class="font-mono text-xs text-emerald-400">{{ $author->job ?: 'Developer Author' }}</p>
            <p class="mt-2 text-sm text-slate-400">{{ $author->bio }}</p>
        </div>
    </div>
    <div class="space-y-4">
        @foreach($posts as $post)
            <article class="rounded-xl border border-slate-800 bg-slate-900/60 p-5">
                <h2 class="text-lg font-bold text-white hover:text-emerald-400"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                <p class="mt-1 text-sm text-slate-400">{{ $post->excerpt(140) }}</p>
            </article>
        @endforeach
    </div>
</div>
@endsection

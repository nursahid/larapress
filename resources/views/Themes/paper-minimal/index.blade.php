@extends('Themes.paper-minimal.layout')

@section('content')
<div class="mx-auto max-w-3xl px-4 sm:px-6 py-14">
    <h1 class="font-serif text-3xl font-bold text-slate-900">{{ $archiveTitle }}</h1>
    <p class="mt-2 text-sm text-slate-500 mb-10">{{ $archiveSubtitle }}</p>

    <div class="divide-y divide-slate-100">
        @forelse($posts as $post)
            <article class="py-7">
                <div class="text-xs text-slate-400 mb-1.5">{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }} &middot; {{ $post->read_time }} mnt</div>
                <h2 class="font-serif text-xl font-bold text-slate-900 hover:text-slate-600"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                <p class="mt-2 text-sm text-slate-600">{{ $post->excerpt(180) }}</p>
            </article>
        @empty
            <p class="py-8 text-sm text-slate-500">Belum ada tulisan.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $posts->links() }}</div>
</div>
@endsection

@extends('Themes.larapress-editorial.layout')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8 rounded-2xl border border-slate-200/80 bg-white p-8 shadow-xs flex flex-col sm:flex-row items-center gap-6">
        <img src="{{ $author->avatarUrl() }}" alt="{{ $author->fullname }}" class="h-20 w-20 rounded-full object-cover border-2 border-slate-200">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900">{{ $author->fullname }}</h1>
            <p class="text-sm font-medium text-blue-600">{{ $author->job ?: 'Penulis LaraPress' }}</p>
            <p class="mt-2 text-sm text-slate-600 max-w-2xl">{{ $author->bio ?: 'Belum ada biodata.' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($posts as $post)
            <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                <a href="{{ route('blog.show', $post->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                    <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                </a>
                <div class="p-5">
                    <h2 class="font-serif text-lg font-bold text-slate-900 group-hover:text-blue-600">
                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $post->excerpt(110) }}</p>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-8">{{ $posts->links() }}</div>
</div>
@endsection

@extends('Themes.paper-minimal.layout')

@section('content')
<div class="mx-auto max-w-3xl px-4 sm:px-6 py-14">
    <h1 class="font-serif text-3xl font-bold text-slate-900">{{ $author->fullname }}</h1>
    <p class="mt-2 text-sm text-slate-500 mb-10">{{ $author->bio }}</p>
    <div class="divide-y divide-slate-100">
        @foreach($posts as $post)
            <article class="py-6">
                <h2 class="font-serif text-xl font-bold"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                <p class="mt-1 text-sm text-slate-600">{{ $post->excerpt(160) }}</p>
            </article>
        @endforeach
    </div>
</div>
@endsection

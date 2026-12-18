@extends('Themes.paper-minimal.layout')

@section('content')
<div class="mx-auto max-w-3xl px-4 sm:px-6 py-14">
    <div class="mb-12 border-b border-slate-100 pb-8">
        <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-2">Jurnal &amp; Esai</p>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">{{ config_db('site_name', 'LaraPress') }}</h1>
        <p class="mt-3 text-slate-500 text-base leading-relaxed">{{ config_db('site_tagline', 'Publikasi Teknologi, Tutorial & Catatan Kode Modern') }}</p>
    </div>

    <div class="divide-y divide-slate-100">
        @foreach(($featured->concat($posts->getCollection()))->unique('id') as $post)
            <article class="py-8 first:pt-0">
                <div class="flex items-center gap-3 text-xs text-slate-400 mb-2">
                    <time>{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d F Y') }}</time>
                    <span>&middot;</span>
                    <span>{{ $post->read_time }} menit baca</span>
                    @if($post->categories->first())
                        <span>&middot;</span>
                        <a href="{{ route('blog.category', $post->categories->first()->category_slug) }}" class="text-slate-600 hover:underline">{{ $post->categories->first()->category_name }}</a>
                    @endif
                </div>
                <h2 class="font-serif text-2xl font-bold text-slate-900 leading-snug hover:text-slate-600 transition">
                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                </h2>
                <p class="mt-2.5 text-slate-600 leading-relaxed">{{ $post->excerpt(200) }}</p>
            </article>
        @endforeach
    </div>

    <div class="mt-10">{{ $posts->links() }}</div>
</div>
@endsection

@extends('Themes.larapress-editorial.layout')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8 rounded-2xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl font-bold text-slate-900">{{ $archiveTitle }}</h1>
                <p class="mt-2 text-sm text-slate-600">{{ $archiveSubtitle }}</p>
            </div>
            <form action="{{ route('blog.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Kata kunci..."
                       class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-blue-500 focus:bg-white focus:outline-none">
                <select name="difficulty" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="">Semua Level</option>
                    <option value="beginner" @selected(($difficulty ?? '') === 'beginner')>Beginner</option>
                    <option value="intermediate" @selected(($difficulty ?? '') === 'intermediate')>Intermediate</option>
                    <option value="advanced" @selected(($difficulty ?? '') === 'advanced')>Advanced</option>
                </select>
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-600 transition">
                    <i class="fa-solid fa-filter mr-1.5"></i>Filter
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @forelse($posts as $post)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs hover:shadow-md transition">
                        <a href="{{ route('blog.show', $post->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                            <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        </a>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 text-xs mb-2">
                                    @if($post->categories->first())
                                        <span class="font-semibold text-blue-600">{{ $post->categories->first()->category_name }}</span>
                                    @endif
                                    <span class="text-slate-400">&middot; {{ $post->read_time }} mnt</span>
                                </div>
                                <h2 class="font-serif text-lg font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-2">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h2>
                                <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $post->excerpt(120) }}</p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                                <span>{{ $post->user?->fullname ?: $post->author }}</span>
                                <span>{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                        <i class="fa-solid fa-magnifying-glass text-3xl text-slate-300 mb-3"></i>
                        <p class="text-slate-600 font-medium">Tidak ada artikel yang cocok ditemukan.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-8">{{ $posts->links() }}</div>
        </div>
        <div class="lg:col-span-4">
            @include(theme_part('sidebar'))
        </div>
    </div>
</div>
@endsection

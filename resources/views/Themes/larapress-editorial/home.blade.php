@extends('Themes.larapress-editorial.layout')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    {{-- Hero Bento Featured Story --}}
    @if($featured->isNotEmpty() && empty($activeCategorySlug))
        @php
            $lead = $featured->first();
            $side = $featured->slice(1);
        @endphp
        <section class="mb-12">
            <div class="flex items-center justify-between mb-5">
                <h1 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    Sorotan Redaksi
                </h1>
                <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1.5">
                    <span>Semua Artikel</span><i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Lead Story --}}
                <article class="lg:col-span-7 group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs flex flex-col">
                    <a href="{{ route('blog.show', $lead->slug) }}" class="block overflow-hidden aspect-[16/9] bg-slate-100">
                        <img src="{{ $lead->coverUrl() }}" alt="{{ $lead->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                    </a>
                    <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold mb-3">
                                @foreach($lead->categories as $cat)
                                    <a href="{{ route('blog.category', $cat->category_slug) }}" class="rounded-full bg-blue-50 px-3 py-1 text-blue-700 hover:bg-blue-100">
                                        {{ $cat->category_name }}
                                    </a>
                                @endforeach
                                <span class="text-slate-400">&middot; {{ $lead->read_time }} menit baca</span>
                            </div>
                            <h2 class="font-serif text-2xl sm:text-3xl font-bold leading-tight text-slate-900 group-hover:text-blue-600 transition">
                                <a href="{{ route('blog.show', $lead->slug) }}">{{ $lead->title }}</a>
                            </h2>
                            <p class="mt-3 text-slate-600 leading-relaxed line-clamp-3">{{ $lead->excerpt(200) }}</p>
                        </div>
                        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-500">
                            <span class="font-medium text-slate-800">
                                <i class="fa-regular fa-user mr-1.5 text-slate-400"></i>{{ $lead->user?->fullname ?: $lead->author }}
                            </span>
                            <span><i class="fa-regular fa-calendar mr-1"></i>{{ optional($lead->published_at ?? $lead->created_at)->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>
                </article>

                {{-- 2 Side Highlights --}}
                <div class="lg:col-span-5 flex flex-col gap-6">
                    @foreach($side as $item)
                        <article class="group flex-1 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs flex flex-col justify-between hover:border-blue-300 transition">
                            <div>
                                <div class="flex items-center gap-2 text-xs font-semibold mb-2">
                                    @if($item->categories->first())
                                        <span class="text-blue-600 uppercase tracking-wider">{{ $item->categories->first()->category_name }}</span>
                                    @endif
                                    <span class="text-slate-400">&middot; {{ $item->read_time }} mnt</span>
                                </div>
                                <h3 class="font-serif text-xl font-bold leading-snug text-slate-900 group-hover:text-blue-600 transition">
                                    <a href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a>
                                </h3>
                                <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $item->excerpt(130) }}</p>
                            </div>
                            <div class="mt-4 flex items-center justify-between text-xs text-slate-400">
                                <span>{{ $item->user?->fullname ?: $item->author }}</span>
                                <span>{{ optional($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Category Filter Pills --}}
    <div class="mb-8 flex items-center gap-2 overflow-x-auto pb-2">
        <a href="{{ route('home') }}"
           class="shrink-0 rounded-full px-4 py-1.5 text-xs font-semibold transition {{ empty($activeCategorySlug) ? 'bg-slate-900 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-100' }}">
            Semua Topik
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('home', ['category' => $cat->category_slug]) }}"
               class="shrink-0 rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $activeCategorySlug === $cat->category_slug ? 'bg-blue-600 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-100' }}">
                {{ $cat->category_name }}
            </a>
        @endforeach
    </div>

    {{-- Main Grid + Sidebar --}}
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
                                        <a href="{{ route('blog.category', $post->categories->first()->category_slug) }}" class="font-semibold text-blue-600 hover:underline">
                                            {{ $post->categories->first()->category_name }}
                                        </a>
                                    @endif
                                    @if($post->difficulty_level)
                                        <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-slate-500">{{ $post->difficulty_level }}</span>
                                    @endif
                                </div>
                                <h3 class="font-serif text-lg font-bold leading-snug text-slate-900 group-hover:text-blue-600 transition line-clamp-2">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $post->excerpt(120) }}</p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                                <span><i class="fa-regular fa-clock mr-1"></i>{{ $post->read_time }} mnt</span>
                                <span>{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                        <i class="fa-regular fa-newspaper text-3xl text-slate-300 mb-3"></i>
                        <p class="text-slate-600 font-medium">Belum ada artikel untuk kategori ini.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        </div>

        <div class="lg:col-span-4">
            @include(theme_part('sidebar'))
        </div>
    </div>
</div>
@endsection

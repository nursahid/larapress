@extends('Themes.midnight-ink.layout')

@section('content')
<article class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8">
            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-2 font-mono text-xs mb-4">
                    @foreach($blog->categories as $cat)
                        <a href="{{ route('blog.category', $cat->category_slug) }}" class="rounded bg-emerald-500/15 border border-emerald-500/30 px-2.5 py-1 text-emerald-400">{{ $cat->category_name }}</a>
                    @endforeach
                    <span class="text-slate-400">&middot; {{ $blog->read_time }} min read</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold text-white leading-tight">{{ $renderedTitle }}</h1>
                <div class="mt-4 pb-6 border-b border-slate-800 flex flex-wrap gap-4 font-mono text-xs text-slate-400">
                    <span><i class="fa-regular fa-user text-emerald-400 mr-1"></i>{{ $blog->user?->fullname ?: $blog->author }}</span>
                    <span><i class="fa-regular fa-calendar text-emerald-400 mr-1"></i>{{ optional($blog->published_at ?? $blog->created_at)->format('Y-m-d') }}</span>
                    <span><i class="fa-regular fa-eye text-emerald-400 mr-1"></i>{{ number_format($blog->viewers) }}</span>
                </div>

                {!! render_action('before_post_content', $blog) !!}
                <div class="prose prose-invert prose-emerald prose-lg max-w-[68ch] mx-auto mt-6">
                    {!! $renderedContent !!}
                </div>
                {!! render_action('after_post_content', $blog) !!}
            </div>

            <section id="komentar" class="mt-8 rounded-2xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
                <h2 class="text-lg font-bold text-white mb-5"><i class="fa-regular fa-comments text-emerald-400 mr-2"></i>Komentar ({{ $blog->rootComments->count() }})</h2>
                @if($allowComments)
                    <form action="{{ route('blog.comment.store', $blog->slug) }}" method="POST" class="mb-6 space-y-3">
                        @csrf
                        <input type="hidden" name="parent_id" id="lp-reply-parent" value="0">
                        @guest
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="text" name="comment_name" placeholder="Nama" required class="rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                                <input type="email" name="email" placeholder="Email" required class="rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white">
                            </div>
                        @endguest
                        <textarea name="comments" rows="3" required placeholder="Tulis komentar..." class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white"></textarea>
                        <button type="submit" class="rounded-lg bg-emerald-500 px-4 py-2 text-xs font-bold text-slate-950 hover:bg-emerald-400 transition">Kirim Komentar</button>
                    </form>
                @endif
                <div class="space-y-4">
                    @foreach($blog->rootComments as $c)
                        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                            <div class="flex justify-between text-xs"><strong class="text-emerald-400">{{ $c->comment_name }}</strong><span class="text-slate-500">{{ $c->created_at->diffForHumans() }}</span></div>
                            <p class="mt-2 text-sm text-slate-300">{{ $c->comments }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
        <div class="lg:col-span-4">@include(theme_part('sidebar'))</div>
    </div>
</article>
@endsection

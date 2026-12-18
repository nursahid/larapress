@extends('Themes.paper-minimal.layout')

@section('content')
<article class="mx-auto max-w-3xl px-4 sm:px-6 py-14">
    <div class="text-xs text-slate-400 mb-4 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-slate-900"><i class="fa-solid fa-arrow-left mr-1"></i>Kembali</a>
        <span>&middot;</span>
        <span>{{ optional($blog->published_at ?? $blog->created_at)->translatedFormat('d F Y') }}</span>
        <span>&middot;</span>
        <span>{{ $blog->read_time }} menit baca</span>
    </div>

    <h1 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-slate-900">{{ $renderedTitle }}</h1>
    <p class="mt-3 text-sm text-slate-500">Oleh {{ $blog->user?->fullname ?: $blog->author }}</p>

    {!! render_action('before_post_content', $blog) !!}
    <div class="prose prose-slate prose-lg max-w-[68ch] mt-10 prose-headings:font-serif">
        {!! $renderedContent !!}
    </div>
    {!! render_action('after_post_content', $blog) !!}

    <section id="komentar" class="mt-14 border-t border-slate-100 pt-10">
        <h2 class="font-serif text-xl font-bold text-slate-900 mb-5">Komentar ({{ $blog->rootComments->count() }})</h2>
        @if($allowComments)
            <form action="{{ route('blog.comment.store', $blog->slug) }}" method="POST" class="mb-8 space-y-3">
                @csrf
                <input type="hidden" name="parent_id" value="0">
                @guest
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="comment_name" placeholder="Nama" required class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        <input type="email" name="email" placeholder="Email" required class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                @endguest
                <textarea name="comments" rows="3" required placeholder="Tulis tanggapan..." class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"></textarea>
                <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2 text-xs font-semibold text-white hover:bg-slate-700">Kirim</button>
            </form>
        @endif
        <div class="space-y-4">
            @foreach($blog->rootComments as $c)
                <div class="border-b border-slate-100 pb-4">
                    <div class="text-xs text-slate-400"><strong class="text-slate-800">{{ $c->comment_name }}</strong> &middot; {{ $c->created_at->diffForHumans() }}</div>
                    <p class="mt-1.5 text-sm text-slate-700">{{ $c->comments }}</p>
                </div>
            @endforeach
        </div>
    </section>
</article>
@endsection

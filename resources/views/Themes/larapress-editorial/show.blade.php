@extends('Themes.larapress-editorial.layout')

@section('content')
<article class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumb --}}
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-blue-600"><i class="fa-solid fa-house mr-1"></i>Beranda</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <a href="{{ route('blog.index') }}" class="hover:text-blue-600">Artikel</a>
        @if($blog->categories->first())
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
            <a href="{{ route('blog.category', $blog->categories->first()->category_slug) }}" class="hover:text-blue-600">{{ $blog->categories->first()->category_name }}</a>
        @endif
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 sm:p-10 shadow-xs">
                {{-- Header Meta --}}
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold mb-4">
                    @foreach($blog->categories as $cat)
                        <a href="{{ route('blog.category', $cat->category_slug) }}" class="rounded-full bg-blue-50 px-3 py-1 text-blue-700 hover:bg-blue-100">
                            {{ $cat->category_name }}
                        </a>
                    @endforeach
                    @if($blog->difficulty_level)
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-600 uppercase">{{ $blog->difficulty_level }}</span>
                    @endif
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-slate-900">
                    {{ $renderedTitle }}
                </h1>

                <div class="mt-5 flex flex-wrap items-center gap-4 text-xs text-slate-500 pb-6 border-b border-slate-100">
                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-800">
                        <i class="fa-regular fa-user text-slate-400"></i>
                        @if($blog->user)
                            <a href="{{ route('blog.author', $blog->user->username) }}" class="hover:text-blue-600">{{ $blog->user->fullname }}</a>
                        @else
                            {{ $blog->author }}
                        @endif
                    </span>
                    <span><i class="fa-regular fa-calendar mr-1"></i>{{ optional($blog->published_at ?? $blog->created_at)->translatedFormat('d F Y') }}</span>
                    <span><i class="fa-regular fa-clock mr-1"></i>{{ $blog->read_time }} menit baca</span>
                    <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($blog->viewers) }} dibaca</span>
                </div>

                {{-- Cover --}}
                @if($blog->image)
                    <figure class="my-7 overflow-hidden rounded-xl border border-slate-100">
                        <img src="{{ $blog->coverUrl() }}" alt="{{ $blog->title }}" class="w-full max-h-[440px] object-cover">
                        @if($blog->image_caption)
                            <figcaption class="bg-slate-50 px-4 py-2 text-xs text-slate-500 italic">{{ $blog->image_caption }}</figcaption>
                        @endif
                    </figure>
                @endif

                {!! render_action('before_post_content', $blog) !!}

                {{-- Article Content (68ch optimal editorial measure) --}}
                <div class="prose prose-slate prose-lg max-w-[68ch] mx-auto mt-6 prose-headings:font-serif prose-a:text-blue-600 prose-pre:bg-slate-900">
                    {!! $renderedContent !!}
                </div>

                {!! render_action('after_post_content', $blog) !!}

                {{-- Attachments --}}
                @if($blog->files->isNotEmpty())
                    <div class="mt-10 rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <h3 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-paperclip text-blue-600"></i>
                            <span>Lampiran Unduhan</span>
                        </h3>
                        <ul class="space-y-2">
                            @foreach($blog->files as $att)
                                <li class="flex items-center justify-between rounded-lg bg-white border border-slate-200 px-4 py-2.5 text-sm">
                                    <span class="truncate font-medium text-slate-700"><i class="fa-regular fa-file-lines mr-2 text-slate-400"></i>{{ $att->file_original_name ?: $att->file_name }}</span>
                                    <a href="{{ route('blog.attachment', $att->id_blog_file) }}" class="shrink-0 inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                        <i class="fa-solid fa-download"></i><span>Unduh ({{ $att->count }})</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Tags --}}
                @if($blog->tagList->isNotEmpty())
                    <div class="mt-8 pt-6 border-t border-slate-100 flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold text-slate-400 uppercase mr-1"><i class="fa-solid fa-tags mr-1"></i>Tag:</span>
                        @foreach($blog->tagList as $t)
                            <a href="{{ route('blog.tag', $t->tag_slug) }}" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700 hover:bg-blue-600 hover:text-white transition">
                                #{{ $t->tag_name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Author Card --}}
                @if($blog->user)
                    <div class="mt-8 rounded-2xl border border-slate-200/80 bg-slate-50/70 p-6 flex flex-col sm:flex-row items-start gap-4">
                        <img src="{{ $blog->user->avatarUrl() }}" alt="{{ $blog->user->fullname }}" class="h-14 w-14 rounded-full object-cover border border-slate-200 shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('blog.author', $blog->user->username) }}" class="font-bold text-slate-900 hover:text-blue-600">{{ $blog->user->fullname }}</a>
                                @if($blog->user->job)
                                    <span class="text-xs text-slate-500">&middot; {{ $blog->user->job }}</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-slate-600">{{ $blog->user->bio ?: 'Kontributor editorial LaraPress.' }}</p>
                            <div class="mt-2 flex items-center gap-3 text-xs text-slate-500">
                                @if($blog->user->website)<a href="{{ $blog->user->website }}" target="_blank" class="hover:text-blue-600"><i class="fa-solid fa-globe mr-1"></i>Website</a>@endif
                                @if($blog->user->facebook_url)<a href="{{ $blog->user->facebook_url }}" target="_blank" class="hover:text-blue-600"><i class="fa-brands fa-facebook"></i></a>@endif
                                @if($blog->user->instagram_url)<a href="{{ $blog->user->instagram_url }}" target="_blank" class="hover:text-pink-600"><i class="fa-brands fa-instagram"></i></a>@endif
                                @if($blog->user->youtube_url)<a href="{{ $blog->user->youtube_url }}" target="_blank" class="hover:text-red-600"><i class="fa-brands fa-youtube"></i></a>@endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Comments Section --}}
            <section id="komentar" class="mt-8 rounded-2xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-xs">
                <h2 class="font-serif text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <i class="fa-regular fa-comments text-blue-600"></i>
                    <span>Diskusi &amp; Komentar ({{ $blog->rootComments->count() }})</span>
                </h2>

                @if($allowComments)
                    <form action="{{ route('blog.comment.store', $blog->slug) }}" method="POST" class="mb-8 space-y-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                        @csrf
                        <input type="hidden" name="parent_id" id="lp-reply-parent" value="0">
                        <div id="lp-reply-banner" class="hidden items-center justify-between rounded-lg bg-blue-50 px-3 py-2 text-xs text-blue-700">
                            <span>Membalas komentar <strong id="lp-reply-name"></strong></span>
                            <button type="button" onclick="window.lpCancelReply()" class="font-semibold underline">Batal</button>
                        </div>

                        @guest
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap *</label>
                                    <input type="text" name="comment_name" value="{{ old('comment_name') }}" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email *</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                                </div>
                            </div>
                        @endguest

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Komentar *</label>
                            <textarea name="comments" rows="3" required placeholder="Tulis tanggapan atau pertanyaan Anda..." class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">{{ old('comments') }}</textarea>
                        </div>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-600 transition">
                            <i class="fa-solid fa-paper-plane text-xs"></i><span>Kirim Komentar</span>
                        </button>
                    </form>
                @else
                    <p class="mb-6 text-sm text-slate-500 italic">Komentar ditutup untuk artikel ini.</p>
                @endif

                <div class="space-y-5">
                    @forelse($blog->rootComments as $c)
                        <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-sm text-slate-900">{{ $c->comment_name }}</span>
                                <span class="text-xs text-slate-400">{{ $c->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-2 text-sm text-slate-700 leading-relaxed">{{ $c->comments }}</p>
                            @if($allowComments)
                                <button type="button" onclick="window.lpReplyTo({{ $c->id_blog_comment }}, @js($c->comment_name))"
                                        class="mt-2 text-xs font-semibold text-blue-600 hover:underline">
                                    <i class="fa-solid fa-reply mr-1"></i>Balas
                                </button>
                            @endif

                            @if($c->replies->isNotEmpty())
                                <div class="mt-4 space-y-3 border-l-2 border-blue-200 pl-4">
                                    @foreach($c->replies as $reply)
                                        <div class="rounded-lg bg-white border border-slate-100 p-3">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-semibold text-xs text-slate-900">{{ $reply->comment_name }}</span>
                                                <span class="text-[11px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="mt-1 text-sm text-slate-700">{{ $reply->comments }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada komentar. Jadilah yang pertama berdiskusi!</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="lg:col-span-4">
            @include(theme_part('sidebar'))
        </div>
    </div>
</article>
@endsection

@extends('admin.layout')
@section('title', 'Dashboard Redaksi')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
            <span>Total Artikel</span><i class="fa-solid fa-newspaper text-blue-600 text-base"></i>
        </div>
        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_posts'] }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ $stats['published_posts'] }} terbit &middot; {{ $stats['draft_posts'] }} draf</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
            <span>Total Pembacaan</span><i class="fa-solid fa-eye text-emerald-600 text-base"></i>
        </div>
        <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($stats['total_views']) }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ $stats['total_comments'] }} komentar ({{ $stats['pending_comments'] }} menunggu)</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
            <span>File Manager</span><i class="fa-solid fa-photo-film text-amber-500 text-base"></i>
        </div>
        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_files'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Media &amp; lampiran terindeks</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
            <span>Ekstensi &amp; Tema</span><i class="fa-solid fa-plug text-violet-600 text-base"></i>
        </div>
        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['active_plugins'] }}/{{ $stats['total_plugins'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Tema: <strong class="text-slate-700">{{ $stats['active_theme'] }}</strong></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Artikel Terbaru</h2>
            <a href="{{ route('admin.blogs.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Kelola Semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($recentPosts as $post)
                <div class="py-3 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <a href="{{ route('admin.blogs.edit', $post) }}" class="block truncate text-sm font-semibold text-slate-800 hover:text-blue-600">{{ $post->title }}</a>
                        <p class="text-xs text-slate-400">{{ $post->author }} &middot; {{ number_format($post->viewers) }} views</p>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $post->status === 'publish' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $post->status }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Komentar Terbaru</h2>
            <a href="{{ route('admin.comments.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Moderasi</a>
        </div>
        <div class="space-y-3">
            @forelse($recentComments as $c)
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 text-xs">
                    <div class="flex justify-between font-semibold text-slate-800">
                        <span>{{ $c->comment_name }}</span>
                        <span class="{{ $c->is_active ? 'text-emerald-600' : 'text-amber-600' }}">{{ $c->is_active ? 'Aktif' : 'Menunggu' }}</span>
                    </div>
                    <p class="mt-1 text-slate-600 line-clamp-2">{{ $c->comments }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada komentar.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

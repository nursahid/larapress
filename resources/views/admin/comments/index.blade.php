@extends('admin.layout')
@section('title', 'Moderasi Komentar')

@section('content')
<div class="mb-5 flex items-center gap-2">
    <a href="{{ route('admin.comments.index') }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ !request('status') ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">Semua</a>
    <a href="{{ route('admin.comments.index', ['status' => 'pending']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ request('status') === 'pending' ? 'bg-amber-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">Menunggu Moderasi</a>
    <a href="{{ route('admin.comments.index', ['status' => 'approved']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ request('status') === 'approved' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">Disetujui</a>
</div>

<div class="rounded-2xl border border-slate-200 bg-white shadow-xs divide-y divide-slate-100">
    @forelse($comments as $c)
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <div class="flex items-center gap-2 text-xs">
                    <strong class="text-slate-900">{{ $c->comment_name }}</strong>
                    <span class="text-slate-400">({{ $c->email ?: 'guest' }})</span>
                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $c->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $c->is_active ? 'Aktif' : 'Pending' }}</span>
                </div>
                <p class="mt-1.5 text-sm text-slate-700">{{ $c->comments }}</p>
                @if($c->blog)
                    <p class="mt-1 text-xs text-slate-400">Pada: <a href="{{ route('blog.show', $c->blog->slug) }}" target="_blank" class="text-blue-600 hover:underline">{{ $c->blog->title }}</a></p>
                @endif
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <form action="{{ route('admin.comments.toggle', $c) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                        {{ $c->is_active ? 'Sembunyikan' : 'Setujui' }}
                    </button>
                </form>
                <form action="{{ route('admin.comments.destroy', $c) }}" method="POST" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Komentar?', 'Komentar ini akan dihapus permanen.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs text-rose-700"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
    @empty
        <div class="p-10 text-center text-sm text-slate-400">Belum ada komentar.</div>
    @endforelse
</div>
<div class="mt-6">{{ $comments->links() }}</div>
@endsection

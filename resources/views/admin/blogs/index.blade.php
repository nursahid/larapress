@extends('admin.layout')
@section('title', 'Manajemen Artikel Blog')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau slug..." class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="publish" @selected(request('status') === 'publish')>Terbit</option>
            <option value="draft" @selected(request('status') === 'draft')>Draf</option>
            <option value="scheduled" @selected(request('status') === 'scheduled')>Terjadwal</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-600">Filter</button>
    </form>
    <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
        <i class="fa-solid fa-plus"></i><span>Artikel Baru</span>
    </a>
</div>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3">Artikel</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Views</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($blogs as $blog)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $blog->title }}</div>
                        <div class="text-xs text-slate-400">/{{ $blog->slug }} &middot; {{ $blog->read_time }} mnt baca</div>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-600">
                        {{ $blog->categories->pluck('category_name')->implode(', ') ?: '-' }}
                    </td>
                    <td class="px-4 py-3.5">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $blog->status === 'publish' ? 'bg-emerald-50 text-emerald-700' : ($blog->status === 'scheduled' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700') }}">
                            {{ ucfirst($blog->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs font-mono text-slate-600">{{ number_format($blog->viewers) }}</td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1">
                        <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="inline-flex rounded-lg border border-slate-200 px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-100"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="inline-flex rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-100"><i class="fa-solid fa-pen"></i></a>
                        <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="inline" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Artikel?', 'Artikel akan dipindahkan ke tempat sampah.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs text-rose-700 hover:bg-rose-100"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada artikel.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $blogs->links() }}</div>
@endsection

@extends('admin.layout')
@section('title', 'Kategori & Tag Blog')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 space-y-5">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-wrap gap-3 items-end">
            @csrf
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Kategori Baru</label>
                <input type="text" name="category_name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Deskripsi</label>
                <input type="text" name="category_description" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">Tambah</button>
        </form>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Artikel</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($categories as $cat)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $cat->category_name }}</div>
                                <div class="text-xs font-mono text-slate-400">{{ $cat->category_slug }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">{{ $cat->blogs_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Kategori?', 'Kategori ini akan dihapus.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs text-rose-700"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-5">
        <form action="{{ route('admin.tags.store') }}" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex gap-2 items-end">
            @csrf
            <div class="flex-1">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tambah Tag</label>
                <input type="text" name="tag_name" required placeholder="Contoh: Laravel 13" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-600">Simpan</button>
        </form>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Daftar Tag</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($tags as $tag)
                    <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs">
                        <span>#{{ $tag->tag_name }} ({{ $tag->blogs_count }})</span>
                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="inline" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Tag?', 'Tag akan dihapus permanen.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-rose-600"><i class="fa-solid fa-xmark"></i></button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

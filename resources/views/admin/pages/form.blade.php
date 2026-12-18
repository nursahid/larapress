@extends('admin.layout')
@section('title', $page->exists ? 'Edit Halaman' : 'Buat Halaman Baru')

@section('content')
<form action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" method="POST" class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
    @csrf
    @if($page->exists) @method('PUT') @endif
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Halaman *</label>
        <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    @if(!$page->exists)
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Slug URL</label>
            <input type="text" name="slug" value="{{ old('slug') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono">
        </div>
    @endif
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi SEO</label>
        <input type="text" name="description" value="{{ old('description', $page->description) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Konten HTML *</label>
        <textarea name="content" rows="12" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 font-mono text-sm">{{ old('content', $page->content) }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-xs text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active ?? true))><span>Halaman Aktif</span>
    </label>
    <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-xs font-semibold text-white hover:bg-blue-700">Simpan Halaman</button>
</form>
@endsection

@extends('admin.layout')
@section('title', 'Halaman Statis')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.pages.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-plus mr-1"></i>Halaman Baru</a>
</div>
<div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr><th class="px-5 py-3">Judul</th><th class="px-4 py-3">Slug</th><th class="px-4 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($pages as $page)
                <tr>
                    <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $page->title }}</td>
                    <td class="px-4 py-3.5 font-mono text-xs text-slate-500">/page/{{ $page->slug }}</td>
                    <td class="px-4 py-3.5"><span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $page->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $page->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="px-5 py-3.5 text-right space-x-1">
                        <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs text-slate-600"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs text-blue-700"><i class="fa-solid fa-pen"></i></a>
                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Halaman?', 'Halaman statis akan dihapus.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs text-rose-700"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

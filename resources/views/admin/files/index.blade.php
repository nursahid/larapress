@extends('admin.layout')
@section('title', 'File Manager Terpusat')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Folder Tree Sidebar --}}
    <div class="lg:col-span-3 space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3"><i class="fa-solid fa-folder-tree mr-1.5"></i>Direktori</h3>
            <ul class="space-y-1 text-sm">
                <li>
                    <a href="{{ route('admin.files.index', ['type' => $activeType]) }}"
                       class="flex items-center justify-between rounded-lg px-3 py-2 {{ $activeFolderId === 0 ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                        <span><i class="fa-solid fa-layer-group mr-2 text-xs"></i>Semua Folder</span>
                    </a>
                </li>
                @foreach($folders as $folder)
                    <li>
                        <a href="{{ route('admin.files.index', ['folder' => $folder->id, 'type' => $activeType]) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 {{ $activeFolderId === $folder->id ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                            <span class="truncate"><i class="fa-regular fa-folder mr-2 text-xs"></i>{{ $folder->name }}</span>
                            <span class="text-xs text-slate-400">{{ $folder->files_count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <form action="{{ route('admin.files.folders.store') }}" method="POST" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs space-y-3">
            @csrf
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Buat Subfolder</h3>
            <input type="text" name="name" required placeholder="Nama folder..." class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
            <select name="parent_id" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                <option value="0">Root (uploads/media)</option>
                @foreach($folders as $folder)
                    <option value="{{ $folder->id }}">{{ $folder->path }}</option>
                @endforeach
            </select>
            <button type="submit" class="w-full rounded-lg bg-slate-900 py-1.5 text-xs font-semibold text-white hover:bg-blue-600">
                <i class="fa-solid fa-folder-plus mr-1"></i>Buat Folder
            </button>
        </form>

        <form action="{{ route('admin.files.sync') }}" method="POST">
            @csrf
            <button type="submit" class="w-full rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition">
                <i class="fa-solid fa-arrows-rotate mr-1.5"></i>Sinkron File Tak Terdaftar
            </button>
        </form>
    </div>

    {{-- Main File Area --}}
    <div class="lg:col-span-9 space-y-5">
        {{-- Upload Bar --}}
        <form action="{{ route('admin.files.upload') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-wrap items-end gap-3">
            @csrf
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Unggah Berkas (Validasi MIME Asli)</label>
                <input type="file" name="file" required class="w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Folder Tujuan</label>
                <select name="folder_id" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                    @foreach($folders as $folder)
                        <option value="{{ $folder->id }}" @selected($activeFolderId === $folder->id)>{{ $folder->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Alt Text (SEO)</label>
                <input type="text" name="alt_text" placeholder="Deskripsi gambar..." class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
            </div>
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                <i class="fa-solid fa-cloud-arrow-up mr-1"></i>Unggah
            </button>
        </form>

        {{-- Filter & View Mode --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-1.5">
                @foreach(['all' => 'Semua', 'image' => 'Gambar', 'document' => 'Dokumen', 'archive' => 'Arsip', 'video' => 'Video'] as $tk => $tl)
                    <a href="{{ route('admin.files.index', ['folder' => $activeFolderId ?: null, 'type' => $tk, 'q' => $search]) }}"
                       class="rounded-full px-3 py-1 text-xs font-semibold {{ $activeType === $tk ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ $tl }}
                    </a>
                @endforeach
            </div>
            <div class="flex items-center gap-2">
                <form method="GET" class="flex gap-1.5">
                    @if($activeFolderId)<input type="hidden" name="folder" value="{{ $activeFolderId }}">@endif
                    <input type="hidden" name="type" value="{{ $activeType }}">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari berkas..." class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs">
                </form>
                <button type="button" onclick="window.lpToggleFileView('grid')" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-100" title="Tampilan Grid"><i class="fa-solid fa-grip"></i></button>
                <button type="button" onclick="window.lpToggleFileView('list')" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-100" title="Tampilan List"><i class="fa-solid fa-list"></i></button>
            </div>
        </div>

        {{-- Grid View --}}
        <div id="lp-files-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @forelse($files as $file)
                <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs flex flex-col">
                    <div class="h-36 bg-slate-100 flex items-center justify-center overflow-hidden relative">
                        @if($file->isImage())
                            <img src="{{ $file->url() }}" alt="{{ $file->alt_text ?: $file->file_title }}" onclick="window.lpLightbox(@js($file->url()), @js($file->file_title))" class="h-full w-full object-cover cursor-zoom-in">
                        @else
                            <i class="fa-regular fa-file-lines text-4xl text-slate-400"></i>
                        @endif
                        <span class="absolute top-2 right-2 rounded bg-slate-900/75 px-2 py-0.5 text-[10px] font-mono text-white">{{ $file->humanSize() }}</span>
                    </div>
                    <div class="p-3.5 flex-1 flex flex-col justify-between gap-2">
                        <div>
                            <p class="truncate text-sm font-semibold text-slate-800" title="{{ $file->file_title }}">{{ $file->file_title }}</p>
                            <p class="truncate text-[11px] font-mono text-slate-400">{{ $file->mime_type }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-slate-100">
                            <button type="button" onclick="window.lpCopyText(@js($file->url()), 'URL berkas disalin!')" class="rounded border border-slate-200 px-2 py-1 text-[11px] text-slate-600 hover:bg-slate-100"><i class="fa-solid fa-link mr-1"></i>URL</button>
                            <button type="button" onclick="window.lpCopyText(@js('!['.($file->alt_text ?: $file->file_title).']('.$file->url().')'), 'Tag Markdown disalin!')" class="rounded border border-slate-200 px-2 py-1 text-[11px] text-slate-600 hover:bg-slate-100"><i class="fa-brands fa-markdown mr-1"></i>MD</button>
                            <form action="{{ route('admin.files.destroy', $file) }}" method="POST" class="ml-auto" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Berkas?', 'Berkas akan dihapus (soft delete).')">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded border border-rose-200 bg-rose-50 px-2 py-1 text-[11px] text-rose-700"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-400">Belum ada berkas pada filter ini.</div>
            @endforelse
        </div>

        {{-- List View (hidden by default) --}}
        <div id="lp-files-list" class="hidden overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 uppercase text-slate-500">
                    <tr><th class="px-4 py-3">Nama Berkas</th><th class="px-4 py-3">Tipe</th><th class="px-4 py-3">Ukuran</th><th class="px-4 py-3">Folder</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($files as $file)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-800">{{ $file->file_title }}</td>
                            <td class="px-4 py-3 font-mono text-slate-500">{{ $file->mime_type }}</td>
                            <td class="px-4 py-3">{{ $file->humanSize() }}</td>
                            <td class="px-4 py-3">{{ $file->folder?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" onclick="window.lpCopyText(@js($file->url()), 'URL disalin!')" class="rounded border border-slate-200 px-2 py-1 text-slate-600">Salin URL</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>{{ $files->links() }}</div>
    </div>
</div>
@endsection

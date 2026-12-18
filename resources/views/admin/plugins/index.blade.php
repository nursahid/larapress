@extends('admin.layout')
@section('title', 'Manajemen Plugins (WordPress-Style)')

@section('content')
<div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <form action="{{ route('admin.plugins.discover') }}" method="POST">
            @csrf
            <button type="submit" class="rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                <i class="fa-solid fa-magnifying-glass mr-1.5"></i>Pindai Direktori plugins/
            </button>
        </form>
    </div>
    <form action="{{ route('admin.plugins.upload') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
        @csrf
        <input type="file" name="plugin_zip" accept=".zip" required class="text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700">
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-600">
            <i class="fa-solid fa-upload mr-1"></i>Unggah Plugin ZIP
        </button>
    </form>
</div>

<div class="space-y-4">
    @foreach($plugins as $plugin)
        <div class="rounded-2xl border {{ $plugin->is_active ? 'border-emerald-300 bg-white' : 'border-slate-200 bg-slate-50/70' }} p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $plugin->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-200 text-slate-500' }}">
                        <i class="{{ $plugin->icon }} text-lg"></i>
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-bold text-slate-900">{{ $plugin->name }}</h3>
                            <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-[10px] text-slate-500">v{{ $plugin->version }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $plugin->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $plugin->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-600 max-w-2xl">{{ $plugin->description }}</p>
                        <p class="mt-1.5 text-[11px] font-mono text-slate-400">Slug: {{ $plugin->slug }} &middot; Author: {{ $plugin->author }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <form action="{{ route('admin.plugins.toggle', $plugin->slug) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $plugin->is_active ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                            {{ $plugin->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    @if(!$plugin->is_core)
                        <form action="{{ route('admin.plugins.destroy', $plugin->slug) }}" method="POST" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Plugin?', 'Plugin dan konfigurasinya akan dihapus.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs text-rose-700"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>

            @if($plugin->options->isNotEmpty())
                <form action="{{ route('admin.plugins.options.update', $plugin->slug) }}" method="POST" class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-end gap-3">
                    @csrf @method('PUT')
                    @foreach($plugin->options as $opt)
                        <div>
                            <label class="block text-[11px] font-mono font-semibold text-slate-500 mb-1">{{ $opt->option_key }}</label>
                            <input type="text" name="options[{{ $opt->option_key }}]" value="{{ $opt->option_value }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-mono">
                        </div>
                    @endforeach
                    <button type="submit" class="rounded-lg bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-600">Simpan Opsi</button>
                </form>
            @endif
        </div>
    @endforeach
</div>
@endsection

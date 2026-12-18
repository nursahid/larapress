@extends('admin.layout')
@section('title', 'Manajemen Tema Editorial')

@section('content')
<div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="font-bold text-slate-900">Pasang Tema Kustom (.zip)</h2>
        <p class="text-xs text-slate-500">Dilindungi <code class="font-mono">safe_extract_theme_zip()</code> (anti path-traversal &amp; blokir PHP non-Blade).</p>
    </div>
    <form action="{{ route('admin.themes.upload') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
        @csrf
        <input type="file" name="theme_zip" accept=".zip" required class="text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold">
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-600">
            <i class="fa-solid fa-upload mr-1"></i>Pasang ZIP
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($themes as $theme)
        <div class="rounded-2xl border {{ $theme['is_active'] ? 'border-blue-500 ring-2 ring-blue-100' : 'border-slate-200' }} bg-white overflow-hidden shadow-xs flex flex-col">
            <div class="h-36 p-5 flex flex-col justify-between" style="background: {{ $theme['preview_bg'] }}; color: {{ $theme['preview_fg'] }};">
                <div class="flex items-center justify-between">
                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase" style="background: {{ $theme['accent'] }}; color: #fff;">{{ $theme['mode'] }}</span>
                    @if($theme['is_active'])
                        <span class="rounded-full bg-emerald-500 px-2.5 py-0.5 text-[10px] font-bold text-white"><i class="fa-solid fa-check mr-1"></i>Aktif</span>
                    @endif
                </div>
                <div>
                    <p class="font-serif text-xl font-bold">{{ $theme['name'] }}</p>
                    <p class="text-[11px] opacity-70 font-mono">v{{ $theme['version'] }} &middot; {{ $theme['slug'] }}</p>
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                <p class="text-xs text-slate-600 leading-relaxed">{{ $theme['description'] }}</p>
                <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
                    @if($theme['is_active'])
                        <span class="text-xs font-semibold text-emerald-600"><i class="fa-solid fa-circle-check mr-1"></i>Sedang Digunakan</span>
                    @else
                        <form action="{{ route('admin.themes.activate') }}" method="POST">
                            @csrf
                            <input type="hidden" name="slug" value="{{ $theme['slug'] }}">
                            <button type="submit" class="rounded-lg bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Aktifkan Tema</button>
                        </form>
                    @endif

                    @if(!$theme['is_core'] && !$theme['is_active'])
                        <form action="{{ route('admin.themes.destroy', $theme['slug']) }}" method="POST" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Tema?', 'Direktori tema kustom ini akan dihapus.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs text-rose-700"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

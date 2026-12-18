@extends('admin.layout')
@section('title', 'Pengaturan Situs')

@section('content')
<form action="{{ route('admin.config.update') }}" method="POST" class="space-y-6 max-w-4xl">
    @csrf @method('PUT')

    @foreach($categories as $cat)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
            <h2 class="font-bold text-slate-900 border-b border-slate-100 pb-3">{{ $cat->category_name }}</h2>
            @foreach($cat->configs as $cfg)
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        {{ $cfg->config_description ?: $cfg->config_name }}
                        <span class="font-mono text-[10px] text-slate-400 ml-1">({{ $cfg->config_name }})</span>
                    </label>

                    @if($cfg->config_name === 'site_theme')
                        <select name="configs[{{ $cfg->config_name }}]" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach($availableThemes as $th)
                                <option value="{{ $th['slug'] }}" @selected($cfg->config_value === $th['slug'])>{{ $th['name'] }} ({{ $th['slug'] }})</option>
                            @endforeach
                        </select>
                    @elseif($cfg->jenis === 'textarea')
                        <textarea name="configs[{{ $cfg->config_name }}]" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $cfg->config_value }}</textarea>
                    @elseif($cfg->jenis === 'boolean')
                        <select name="configs[{{ $cfg->config_name }}]" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="1" @selected($cfg->config_value === '1')>Aktif (Ya)</option>
                            <option value="0" @selected($cfg->config_value === '0')>Nonaktif (Tidak)</option>
                        </select>
                    @else
                        <input type="{{ $cfg->jenis === 'password' ? 'password' : ($cfg->jenis === 'number' ? 'number' : 'text') }}"
                               name="configs[{{ $cfg->config_name }}]" value="{{ $cfg->config_value }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach

    <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 shadow-xs">
        <i class="fa-solid fa-floppy-disk mr-1.5"></i>Simpan Semua Pengaturan
    </button>
</form>
@endsection

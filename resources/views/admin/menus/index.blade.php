@extends('admin.layout')
@section('title', 'Manajemen Menu Navigasi')

@section('content')
<div class="mb-5 flex gap-2">
    @foreach($groups as $grp)
        <a href="{{ route('admin.menus.index', ['group' => $grp->id]) }}"
           class="rounded-lg px-4 py-2 text-xs font-semibold {{ $activeGroup && $activeGroup->id === $grp->id ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
            {{ $grp->title }}
        </a>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.menus.store') }}" method="POST" class="lg:col-span-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 h-fit">
        @csrf
        <input type="hidden" name="group_id" value="{{ $activeGroup?->id ?? 1 }}">
        <h2 class="font-bold text-slate-900 text-sm">Tambah Item Menu</h2>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Judul Menu *</label>
            <input type="text" name="title" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">URL Tujuan *</label>
            <input type="text" name="url" required placeholder="/blog atau https://..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
        </div>
        {{-- Visual FontAwesome IconPickerDropdown --}}
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Icon Class (FontAwesome Lokal)</label>
            <input type="hidden" name="icon" id="lp-icon-input" value="fa-solid fa-newspaper">
            <div class="relative">
                <button type="button" onclick="document.getElementById('lp-icon-dropdown').classList.toggle('hidden')"
                        class="w-full flex items-center justify-between rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <span class="flex items-center gap-2">
                        <i id="lp-icon-preview" class="fa-solid fa-newspaper text-blue-600"></i>
                        <span id="lp-icon-label" class="text-xs font-mono text-slate-700">fa-solid fa-newspaper</span>
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                </button>
                <div id="lp-icon-dropdown" class="hidden absolute z-30 mt-1 w-full rounded-xl border border-slate-200 bg-white p-2 shadow-xl grid grid-cols-2 gap-1 max-h-56 overflow-y-auto">
                    @foreach($iconCatalog as $cls => $label)
                        <button type="button" onclick="window.lpSelectIcon('{{ $cls }}')"
                                class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-xs text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="{{ $cls }} w-4 text-center"></i><span class="truncate">{{ $label }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Target</label>
                <select name="target" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="_self">Tab Sama (_self)</option>
                    <option value="_blank">Tab Baru (_blank)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Urutan</label>
                <input type="number" name="position" value="10" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>
        </div>
        <button type="submit" class="w-full rounded-lg bg-blue-600 py-2 text-xs font-semibold text-white hover:bg-blue-700">Tambah ke Menu</button>
    </form>

    <div class="lg:col-span-7 rounded-2xl border border-slate-200 bg-white shadow-xs divide-y divide-slate-100">
        @forelse($activeGroup?->menus ?? [] as $item)
            <div class="p-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                        <i class="{{ $item->icon ?: 'fa-solid fa-link' }} text-xs"></i>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">{{ $item->title }}</p>
                        <p class="text-xs font-mono text-slate-400">{{ $item->url }} &middot; pos #{{ $item->position }}</p>
                    </div>
                </div>
                <form action="{{ route('admin.menus.destroy', $item) }}" method="POST" onsubmit="return window.lpConfirmSubmit(event, 'Hapus Menu?', 'Item menu akan dihapus.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs text-rose-700"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-slate-400">Belum ada item menu pada grup ini.</div>
        @endforelse
    </div>
</div>
@endsection

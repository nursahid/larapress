<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuGroup;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $groups = MenuGroup::with(['menus' => fn ($q) => $q->orderBy('position')])->get();
        $activeGroupId = $request->integer('group', (int) ($groups->first()?->id ?? 1));
        $activeGroup = $groups->firstWhere('id', $activeGroupId) ?? $groups->first();

        $iconCatalog = [
            'fa-solid fa-house' => 'Beranda',
            'fa-solid fa-newspaper' => 'Artikel',
            'fa-brands fa-laravel' => 'Laravel',
            'fa-brands fa-php' => 'PHP',
            'fa-solid fa-server' => 'Server / DevOps',
            'fa-solid fa-code' => 'Kode',
            'fa-solid fa-terminal' => 'Terminal',
            'fa-solid fa-database' => 'Database',
            'fa-solid fa-book-open' => 'Panduan',
            'fa-solid fa-folder-open' => 'Kategori',
            'fa-solid fa-tags' => 'Tag',
            'fa-solid fa-circle-info' => 'Tentang',
            'fa-solid fa-users' => 'Tim / Penulis',
            'fa-solid fa-shield-halved' => 'Privasi',
            'fa-solid fa-file-contract' => 'Ketentuan',
            'fa-solid fa-envelope' => 'Kontak',
            'fa-solid fa-plug' => 'Plugin',
            'fa-solid fa-palette' => 'Tema',
            'fa-solid fa-rocket' => 'Rilis',
            'fa-solid fa-wand-magic-sparkles' => 'AI / Fitur',
        ];

        return view('admin.menus.index', compact('groups', 'activeGroup', 'iconCatalog'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'group_id' => ['required', 'integer', 'exists:menu_group,id'],
            'parent_id' => ['nullable', 'integer', 'min:0'],
            'title' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:80'],
            'target' => ['nullable', 'in:_self,_blank'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);

        MenuItem::create([
            'group_id' => $data['group_id'],
            'parent_id' => (int) ($data['parent_id'] ?? 0),
            'title' => $data['title'],
            'url' => $data['url'],
            'icon' => $data['icon'] ?? null,
            'target' => $data['target'] ?? '_self',
            'position' => (int) ($data['position'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Item menu berhasil ditambahkan.');
    }

    public function update(Request $request, MenuItem $menu): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:80'],
            'target' => ['nullable', 'in:_self,_blank'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);

        $menu->update([
            'title' => $data['title'],
            'url' => $data['url'],
            'icon' => $data['icon'] ?? null,
            'target' => $data['target'] ?? '_self',
            'position' => (int) ($data['position'] ?? $menu->position),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Item menu berhasil diperbarui.');
    }

    public function destroy(MenuItem $menu): RedirectResponse
    {
        $menu->delete();

        return back()->with('success', 'Item menu dihapus.');
    }
}

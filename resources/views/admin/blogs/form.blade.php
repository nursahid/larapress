@extends('admin.layout')
@section('title', $blog->exists ? 'Edit Artikel' : 'Tulis Artikel Baru')

@section('content')
<form action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    @csrf
    @if($blog->exists) @method('PUT') @endif

    <div class="lg:col-span-8 space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Artikel *</label>
                <input type="text" id="lp-blog-title" name="title" value="{{ old('title', $blog->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base font-semibold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Slug URL (otomatis jika dikosongkan)</label>
                <input type="text" name="slug" value="{{ old('slug', $blog->slug) }}" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm font-mono">
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <label class="text-xs font-semibold text-slate-700">Konten Artikel (HTML &amp; Shortcode didukung) *</label>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" onclick="window.lpInsertSnippet('<h2>Subjudul</h2>\n<p></p>')" class="rounded border border-slate-200 px-2 py-1 text-xs font-mono hover:bg-slate-100">H2</button>
                        <button type="button" onclick="window.lpInsertSnippet('<h3>Bagian</h3>\n<p></p>')" class="rounded border border-slate-200 px-2 py-1 text-xs font-mono hover:bg-slate-100">H3</button>
                        <button type="button" onclick="window.lpInsertSnippet('[callout type=&quot;info&quot; title=&quot;Catatan&quot;]Isi catatan[/callout]')" class="rounded border border-slate-200 px-2 py-1 text-xs hover:bg-slate-100"><i class="fa-solid fa-circle-info mr-1"></i>Callout</button>
                        <button type="button" onclick="window.lpInsertSnippet('[code lang=&quot;php&quot;]\n// Kode Anda\n[/code]')" class="rounded border border-slate-200 px-2 py-1 text-xs hover:bg-slate-100"><i class="fa-solid fa-code mr-1"></i>Code</button>
                        <button type="button" onclick="window.lpOpenFilePicker('editor')" class="rounded-lg bg-slate-900 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-600">
                            <i class="fa-solid fa-photo-film mr-1"></i>Pilih dari File Manager
                        </button>
                        {!! render_action('admin_blog_editor_toolbar') !!}
                    </div>
                </div>
                <textarea id="lp-blog-content" name="content" rows="16" required class="w-full rounded-xl border border-slate-300 px-4 py-3 font-mono text-sm leading-relaxed focus:border-blue-600 focus:outline-none">{{ old('content', $blog->content) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan / Excerpt</label>
                <textarea id="lp-blog-preview" name="preview_content" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('preview_content', $blog->preview_content) }}</textarea>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Meta Description (SEO)</label>
                <input type="text" id="lp-blog-description" name="description" value="{{ old('description', $blog->description) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keywords (SEO)</label>
                <input type="text" id="lp-blog-keywords" name="keywords" value="{{ old('keywords', $blog->keywords) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Publikasi</h3>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="publish" @selected(old('status', $blog->status) === 'publish')>Terbit (Publish)</option>
                    <option value="draft" @selected(old('status', $blog->status) === 'draft')>Draf</option>
                    <option value="scheduled" @selected(old('status', $blog->status) === 'scheduled')>Terjadwal</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jadwal Tayang (published_at)</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($blog->published_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Level</label>
                    <select name="difficulty_level" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">Umum</option>
                        <option value="beginner" @selected(old('difficulty_level', $blog->difficulty_level) === 'beginner')>Beginner</option>
                        <option value="intermediate" @selected(old('difficulty_level', $blog->difficulty_level) === 'intermediate')>Intermediate</option>
                        <option value="advanced" @selected(old('difficulty_level', $blog->difficulty_level) === 'advanced')>Advanced</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Waktu Baca (mnt)</label>
                    <input type="number" name="read_time" value="{{ old('read_time', $blog->read_time) }}" min="1" placeholder="Auto" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                </div>
            </div>
            <div class="space-y-2 text-xs text-slate-700">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $blog->is_featured))><span>Sorotan Utama (Featured Hero)</span></label>
                <label class="flex items-center gap-2"><input type="checkbox" name="post_comment_status" value="1" @checked(old('post_comment_status', $blog->post_comment_status ?? true))><span>Izinkan Komentar Pembaca</span></label>
            </div>
            <button type="submit" class="w-full rounded-lg bg-blue-600 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                <i class="fa-solid fa-floppy-disk mr-1.5"></i>{{ $blog->exists ? 'Simpan Perubahan' : 'Publikasikan Artikel' }}
            </button>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Gambar Sampul</h3>
            <input type="text" id="lp-blog-image" name="image" value="{{ old('image', $blog->image) }}" placeholder="uploads/blogs/features/..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs font-mono">
            <button type="button" onclick="window.lpOpenFilePicker('cover')" class="w-full rounded-lg border border-slate-300 bg-slate-50 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                <i class="fa-solid fa-image mr-1.5"></i>Pilih Sampul dari File Manager
            </button>
            <input type="text" name="image_caption" value="{{ old('image_caption', $blog->image_caption) }}" placeholder="Keterangan gambar (opsional)" class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-xs">
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Kategori &amp; Tag</h3>
            <div class="max-h-40 overflow-y-auto space-y-1.5 text-xs">
                @php $selectedCats = old('category_ids', $blog->categories->pluck('category_id')->all()); @endphp
                @foreach($categories as $cat)
                    <label class="flex items-center gap-2"><input type="checkbox" name="category_ids[]" value="{{ $cat->category_id }}" @checked(in_array($cat->category_id, $selectedCats))><span>{{ $cat->category_name }}</span></label>
                @endforeach
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tambah Tag Baru (pisah koma)</label>
                <input type="text" name="new_tags" value="{{ old('new_tags') }}" placeholder="Laravel, Tutorial, DevOps" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
            </div>
        </div>
    </div>
</form>

{{-- File Manager Picker Modal --}}
<div id="lp-picker-modal" data-picker-url="{{ route('admin.files.picker') }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="w-full max-w-3xl rounded-2xl bg-white shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3.5">
            <h3 class="font-bold text-slate-900 text-sm"><i class="fa-solid fa-photo-film text-blue-600 mr-2"></i>Pilih Media dari File Manager</h3>
            <button type="button" onclick="window.lpCloseFilePicker()" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div id="lp-picker-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-5 max-h-[60vh] overflow-y-auto"></div>
    </div>
</div>
@endsection

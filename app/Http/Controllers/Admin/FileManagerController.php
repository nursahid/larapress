<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FileFolder;
use App\Models\FileItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FileManagerController extends Controller
{
    protected const BLOCKED_EXTENSIONS = ['php', 'phtml', 'phar', 'sh', 'exe', 'bat', 'cmd', 'com', 'msi', 'dll', 'js', 'jsp', 'asp', 'aspx', 'cgi', 'pl'];

    protected const BLOCKED_MIMES = ['application/x-httpd-php', 'text/x-php', 'application/x-sh', 'application/x-dosexec', 'application/x-executable'];

    public function index(Request $request): View
    {
        $folders = FileFolder::withCount('files')->orderBy('path')->get();
        $activeFolderId = $request->integer('folder');
        $activeType = $request->string('type', 'all')->toString();
        $search = trim($request->string('q')->toString());

        $query = FileItem::with(['folder', 'user'])->latest('id_file');

        if ($activeFolderId > 0) {
            $query->where('folder_id', $activeFolderId);
        }

        if ($activeType !== 'all' && in_array($activeType, ['image', 'document', 'archive', 'video', 'audio', 'other'], true)) {
            $query->where('file_type', $activeType);
        }

        if ($search !== '') {
            $query->where(fn ($q) => $q->where('file_title', 'like', "%{$search}%")->orWhere('file_original_name', 'like', "%{$search}%")->orWhere('alt_text', 'like', "%{$search}%"));
        }

        $files = $query->paginate(24)->withQueryString();

        return view('admin.files.index', compact('folders', 'files', 'activeFolderId', 'activeType', 'search'));
    }

    public function picker(Request $request): JsonResponse
    {
        $type = $request->string('type', 'image')->toString();
        $query = FileItem::where('status', true)->latest('id_file');

        if ($type !== 'all') {
            $query->where('file_type', $type);
        }

        if ($request->filled('q')) {
            $q = trim($request->string('q')->toString());
            $query->where(fn ($sub) => $sub->where('file_title', 'like', "%{$q}%")->orWhere('file_original_name', 'like', "%{$q}%"));
        }

        $items = $query->limit(40)->get()->map(fn (FileItem $f) => [
            'id' => $f->id_file,
            'title' => $f->file_title,
            'alt_text' => $f->alt_text ?: $f->file_title,
            'type' => $f->file_type,
            'mime' => $f->mime_type,
            'size' => $f->humanSize(),
            'relative_path' => $f->relativePath(),
            'url' => $f->url(),
            'is_image' => $f->isImage(),
        ]);

        return response()->json(['data' => $items]);
    }

    public function storeFolder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'integer', 'min:0'],
        ]);

        $parent = ($data['parent_id'] ?? 0) > 0 ? FileFolder::find($data['parent_id']) : null;
        $slug = Str::slug($data['name']) ?: 'folder-'.Str::random(4);
        $path = ($parent ? trim($parent->path, '/') : 'uploads/media').'/'.$slug;

        if (FileFolder::where('path', $path)->exists()) {
            return back()->with('error', 'Folder dengan path tersebut sudah ada.');
        }

        Storage::disk('public')->makeDirectory($path);

        FileFolder::create([
            'parent_id' => $parent?->id ?? 0,
            'name' => $data['name'],
            'slug' => $slug,
            'path' => $path,
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Folder baru berhasil dibuat.');
    }

    public function upload(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:51200'],
            'folder_id' => ['nullable', 'integer', 'exists:file_folders,id'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $uploaded = $request->file('file');
        $ext = strtolower($uploaded->getClientOriginalExtension());
        $realMime = $this->detectRealMime($uploaded->getRealPath());

        if ($this->isForbiddenFile($ext, $realMime)) {
            $msg = "Unggahan ditolak: berkas bertipe {$ext} ({$realMime}) tidak diizinkan demi keamanan.";
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $folder = $request->filled('folder_id')
            ? FileFolder::find($request->integer('folder_id'))
            : FileFolder::first();
        $targetDir = $folder ? trim($folder->path, '/') : 'uploads/media';
        Storage::disk('public')->makeDirectory($targetDir);

        $origName = $uploaded->getClientOriginalName();
        $baseSlug = Str::slug(pathinfo($origName, PATHINFO_FILENAME)) ?: 'file';
        $safeName = $baseSlug.'-'.Str::lower(Str::random(8)).($ext ? '.'.$ext : '');

        $uploaded->storeAs($targetDir, $safeName, 'public');
        $fullDiskPath = Storage::disk('public')->path($targetDir.'/'.$safeName);

        $dimensions = null;
        if (str_starts_with($realMime, 'image/')) {
            $info = @getimagesize($fullDiskPath);
            if ($info) {
                $dimensions = $info[0].'x'.$info[1];
            }
        }

        $item = FileItem::create([
            'folder_id' => $folder?->id,
            'user_id' => $request->user()->id,
            'file_title' => pathinfo($origName, PATHINFO_FILENAME),
            'file_name' => $safeName,
            'file_original_name' => $origName,
            'file_type' => $this->classifyFileType($realMime, $ext),
            'mime_type' => $realMime,
            'file_size' => (int) $uploaded->getSize(),
            'file_path' => $targetDir,
            'file_width_height' => $dimensions,
            'disk' => 'public',
            'alt_text' => $request->string('alt_text')->toString() ?: pathinfo($origName, PATHINFO_FILENAME),
            'status' => true,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'file' => [
                'id' => $item->id_file,
                'title' => $item->file_title,
                'url' => $item->url(),
                'relative_path' => $item->relativePath(),
            ]]);
        }

        return back()->with('success', 'Berkas berhasil diunggah ke File Manager.');
    }

    public function uploadChunk(Request $request): JsonResponse
    {
        $request->validate([
            'upload_id' => ['required', 'alpha_dash', 'max:64'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:500'],
            'original_name' => ['required', 'string', 'max:255'],
            'chunk' => ['required', 'file', 'max:10240'],
            'folder_id' => ['nullable', 'integer', 'exists:file_folders,id'],
        ]);

        $ext = strtolower(pathinfo($request->string('original_name')->toString(), PATHINFO_EXTENSION));
        if (in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
            return response()->json(['ok' => false, 'message' => 'Ekstensi berkas berbahaya ditolak.'], 422);
        }

        $uploadId = $request->string('upload_id')->toString();
        $chunkIndex = $request->integer('chunk_index');
        $totalChunks = $request->integer('total_chunks');
        $tmpDir = storage_path('app/chunks/'.$uploadId);
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir, 0777, true);
        }

        $request->file('chunk')->move($tmpDir, 'part_'.$chunkIndex);

        if ($chunkIndex + 1 < $totalChunks) {
            return response()->json(['ok' => true, 'completed' => false, 'chunk_index' => $chunkIndex]);
        }

        // Assemble chunks
        $folder = $request->filled('folder_id') ? FileFolder::find($request->integer('folder_id')) : FileFolder::first();
        $targetDir = $folder ? trim($folder->path, '/') : 'uploads/media';
        Storage::disk('public')->makeDirectory($targetDir);

        $origName = $request->string('original_name')->toString();
        $safeName = (Str::slug(pathinfo($origName, PATHINFO_FILENAME)) ?: 'file').'-'.Str::lower(Str::random(8)).($ext ? '.'.$ext : '');
        $assembledPath = Storage::disk('public')->path($targetDir.'/'.$safeName);

        $out = fopen($assembledPath, 'wb');
        for ($i = 0; $i < $totalChunks; $i++) {
            $partPath = $tmpDir.'/part_'.$i;
            if (is_file($partPath)) {
                fwrite($out, (string) file_get_contents($partPath));
                @unlink($partPath);
            }
        }
        fclose($out);
        @rmdir($tmpDir);

        $realMime = $this->detectRealMime($assembledPath);
        if ($this->isForbiddenFile($ext, $realMime)) {
            @unlink($assembledPath);

            return response()->json(['ok' => false, 'message' => "MIME asli ({$realMime}) terlarang dan diblokir."], 422);
        }

        $item = FileItem::create([
            'folder_id' => $folder?->id,
            'user_id' => $request->user()->id,
            'file_title' => pathinfo($origName, PATHINFO_FILENAME),
            'file_name' => $safeName,
            'file_original_name' => $origName,
            'file_type' => $this->classifyFileType($realMime, $ext),
            'mime_type' => $realMime,
            'file_size' => (int) filesize($assembledPath),
            'file_path' => $targetDir,
            'disk' => 'public',
            'alt_text' => pathinfo($origName, PATHINFO_FILENAME),
            'status' => true,
        ]);

        return response()->json(['ok' => true, 'completed' => true, 'file_id' => $item->id_file, 'url' => $item->url()]);
    }

    public function update(Request $request, FileItem $file): RedirectResponse
    {
        $data = $request->validate([
            'file_title' => ['required', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'folder_id' => ['nullable', 'integer', 'exists:file_folders,id'],
        ]);

        $file->update($data);

        return back()->with('success', 'Metadata berkas diperbarui.');
    }

    public function destroy(FileItem $file): RedirectResponse
    {
        $file->delete();

        return back()->with('success', 'Berkas berhasil dihapus (soft delete).');
    }

    public function syncUnregistered(Request $request): RedirectResponse
    {
        $registered = 0;
        $folders = FileFolder::all();

        foreach ($folders as $folder) {
            $dir = trim($folder->path, '/');
            if (! Storage::disk('public')->exists($dir)) {
                continue;
            }

            foreach (Storage::disk('public')->files($dir) as $relFile) {
                $fileName = basename($relFile);
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $fullPath = Storage::disk('public')->path($relFile);
                $mime = $this->detectRealMime($fullPath);

                if ($this->isForbiddenFile($ext, $mime)) {
                    continue;
                }

                $exists = FileItem::withTrashed()
                    ->where('file_path', $dir)
                    ->where('file_name', $fileName)
                    ->exists();

                if (! $exists) {
                    FileItem::create([
                        'folder_id' => $folder->id,
                        'user_id' => $request->user()->id,
                        'file_title' => pathinfo($fileName, PATHINFO_FILENAME),
                        'file_name' => $fileName,
                        'file_original_name' => $fileName,
                        'file_type' => $this->classifyFileType($mime, $ext),
                        'mime_type' => $mime,
                        'file_size' => (int) filesize($fullPath),
                        'file_path' => $dir,
                        'disk' => 'public',
                        'alt_text' => pathinfo($fileName, PATHINFO_FILENAME),
                        'status' => true,
                    ]);
                    $registered++;
                }
            }
        }

        return back()->with('success', "Sinkronisasi selesai: {$registered} berkas tak terdaftar berhasil didaftarkan.");
    }

    protected function detectRealMime(string $path): string
    {
        if (! is_file($path)) {
            return 'application/octet-stream';
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $bytes = @file_get_contents($path, false, null, 0, 8192);
        if (is_string($bytes) && $bytes !== '') {
            $detected = @$finfo->buffer($bytes);
            if (is_string($detected) && $detected !== '') {
                return $detected;
            }
        }

        $detected = @$finfo->file($path);

        return is_string($detected) && $detected !== '' ? $detected : 'application/octet-stream';
    }

    protected function isForbiddenFile(string $ext, string $mime): bool
    {
        if (in_array(strtolower($ext), self::BLOCKED_EXTENSIONS, true)) {
            return true;
        }
        foreach (self::BLOCKED_MIMES as $blocked) {
            if (str_contains(strtolower($mime), $blocked)) {
                return true;
            }
        }

        return false;
    }

    protected function classifyFileType(string $mime, string $ext): string
    {
        if (str_starts_with($mime, 'image/')) {
            return 'image';
        }
        if (str_starts_with($mime, 'video/')) {
            return 'video';
        }
        if (str_starts_with($mime, 'audio/')) {
            return 'audio';
        }
        if (in_array($ext, ['zip', 'rar', '7z', 'tar', 'gz'], true)) {
            return 'archive';
        }
        if (in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'md', 'csv'], true)) {
            return 'document';
        }

        return 'other';
    }
}

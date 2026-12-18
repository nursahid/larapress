<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileItem extends Model
{
    use SoftDeletes;

    protected $table = 'files';

    protected $primaryKey = 'id_file';

    protected $fillable = [
        'folder_id',
        'user_id',
        'file_title',
        'file_name',
        'file_original_name',
        'file_description',
        'file_type',
        'mime_type',
        'file_size',
        'file_path',
        'file_width_height',
        'disk',
        'alt_text',
        'status',
        'download_count',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'status' => 'boolean',
            'download_count' => 'integer',
        ];
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(FileFolder::class, 'folder_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function relativePath(): string
    {
        return trim($this->file_path, '/').'/'.$this->file_name;
    }

    public function url(): string
    {
        return asset('storage/'.$this->relativePath());
    }

    public function isImage(): bool
    {
        return $this->file_type === 'image' || str_starts_with((string) $this->mime_type, 'image/');
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        $units = ['KB', 'MB', 'GB', 'TB'];
        $i = 0;
        $val = $bytes / 1024;
        while ($val >= 1024 && $i < count($units) - 1) {
            $val /= 1024;
            $i++;
        }

        return round($val, 2).' '.$units[$i];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = [
        'filename', 'original_name', 'path', 'disk', 'mime_type',
        'size', 'alt_text', 'caption', 'folder', 'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public static function storeAndRegister($file, string $folder = 'uploads', string $disk = 'public'): string
    {
        $originalName = $file->getClientOriginalName();
        $filename = \Illuminate\Support\Str::random(40) . '.' . $file->getClientOriginalExtension();
        $mimeType = $file->getMimeType();
        $size = $file->getSize();

        $metadata = [];
        if (str_starts_with($mimeType, 'image/')) {
            $imageInfo = @getimagesize($file->getPathname());
            if ($imageInfo) {
                $metadata['width'] = $imageInfo[0];
                $metadata['height'] = $imageInfo[1];
            }
        }

        $path = $file->storeAs($folder, $filename, $disk);

        self::create([
            'filename' => $filename,
            'original_name' => $originalName,
            'path' => $path,
            'disk' => $disk,
            'mime_type' => $mimeType,
            'size' => $size,
            'folder' => $folder,
            'metadata' => $metadata,
        ]);

        return $path;
    }

    /**
     * Get the full URL of the media file.
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /**
     * Get human-readable file size.
     */
    public function getHumanSizeAttribute(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 1) . ' ' . $units[$i];
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    public function scopeFolder($query, string $folder)
    {
        return $query->where('folder', $folder);
    }
}

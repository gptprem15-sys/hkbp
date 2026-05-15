<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GalleryItem extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'body', 'image', 'category_id',
        'date_label', 'photo_count', 'status', 'sort_order', 'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($item) {
            if (empty($item->slug)) {
                $item->slug = static::generateUniqueSlug($item->title);
            }
        });

        static::updating(function ($item) {
            if ($item->isDirty('title') && ! $item->isDirty('slug')) {
                $item->slug = static::generateUniqueSlug($item->title, $item->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order');
    }

    /**
     * Get photo count: auto-calculated from images relationship.
     * Falls back to the stored photo_count column if no images.
     */
    public function getPhotoCountDisplayAttribute(): string
    {
        $count = $this->images_count ?? $this->images()->count();
        if ($count > 0) {
            return $count . ' Foto';
        }
        return $this->photo_count ?? '0 Foto';
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->latest();
    }
}

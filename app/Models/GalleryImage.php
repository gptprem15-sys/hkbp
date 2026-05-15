<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $fillable = ['gallery_item_id', 'path', 'filename', 'sort_order'];

    public function galleryItem()
    {
        return $this->belongsTo(GalleryItem::class);
    }
}

<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\GalleryImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CmsGalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = GalleryItem::with('category')->withCount('images');

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $items = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::type('gallery')->active()->ordered()->get();

        return view('cms.gallery.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::type('gallery')->active()->ordered()->get();
        return view('cms.gallery.form', ['item' => new GalleryItem(), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'body' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'date_label' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
            'is_featured' => 'boolean',
            'images' => 'required|array|min:1',
            'images.*' => 'image|max:4096',
            'cover_image' => 'nullable|image|max:4096',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = GalleryItem::max('sort_order') + 1;

        if ($request->hasFile('cover_image')) {
            $validated['image'] = \App\Models\Media::storeAndRegister($request->file('cover_image'), 'gallery', 'public');
        } elseif ($request->hasFile('images')) {
            $firstFile = $request->file('images')[0];
            $validated['image'] = \App\Models\Media::storeAndRegister($firstFile, 'gallery', 'public');
        }

        // Auto-count
        $validated['photo_count'] = count($request->file('images')) . ' Foto';

        unset($validated['images']);
        unset($validated['cover_image']);

        $gallery = GalleryItem::create($validated);

        // Store all images
        foreach ($request->file('images') as $index => $file) {
            $path = \App\Models\Media::storeAndRegister($file, 'gallery', 'public');
            GalleryImage::create([
                'gallery_item_id' => $gallery->id,
                'path' => $path,
                'filename' => $file->getClientOriginalName(),
                'sort_order' => $index,
            ]);
        }

        return redirect()->route('cms.gallery.index')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(GalleryItem $gallery)
    {
        $gallery->load('images');
        $categories = Category::type('gallery')->active()->ordered()->get();
        return view('cms.gallery.form', ['item' => $gallery, 'categories' => $categories]);
    }

    public function update(Request $request, GalleryItem $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'body' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'date_label' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
            'is_featured' => 'boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|max:4096',
            'cover_image' => 'nullable|image|max:4096',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        unset($validated['images']);
        
        if ($request->hasFile('cover_image')) {
            $validated['image'] = \App\Models\Media::storeAndRegister($request->file('cover_image'), 'gallery', 'public');
        }
        unset($validated['cover_image']);

        // Delete selected images
        if ($request->filled('delete_images')) {
            $deleteIds = $request->input('delete_images');
            $toDelete = GalleryImage::whereIn('id', $deleteIds)
                ->where('gallery_item_id', $gallery->id)
                ->get();

            foreach ($toDelete as $img) {
                $img->delete();
            }
        }

        // Add new images
        if ($request->hasFile('images')) {
            $maxSort = $gallery->images()->max('sort_order') ?? -1;
            foreach ($request->file('images') as $index => $file) {
                $path = \App\Models\Media::storeAndRegister($file, 'gallery', 'public');
                GalleryImage::create([
                    'gallery_item_id' => $gallery->id,
                    'path' => $path,
                    'filename' => $file->getClientOriginalName(),
                    'sort_order' => $maxSort + $index + 1,
                ]);
            }
        }

        // Update cover image & photo count
        $gallery->refresh();
        $gallery->load('images');
        $totalImages = $gallery->images->count();
        $validated['photo_count'] = $totalImages . ' Foto';

        if ($totalImages > 0 && !$request->hasFile('images')) {
            // Keep existing cover unless new images are uploaded
        } elseif ($totalImages > 0) {
            $validated['image'] = $gallery->images->first()->path;
        }

        $gallery->update($validated);

        return redirect()->route('cms.gallery.index')->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(GalleryItem $gallery)
    {
        $gallery->delete();
        return redirect()->route('cms.gallery.index')->with('success', 'Item galeri berhasil dihapus.');
    }
}

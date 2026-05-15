<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsMediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('original_name', 'like', "%{$search}%")
                  ->orWhere('alt_text', 'like', "%{$search}%")
                  ->orWhere('caption', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && $request->type !== 'Semua Media') {
            if ($request->type === 'Images') {
                $query->where('mime_type', 'like', 'image/%');
            } elseif ($request->type === 'Documents') {
                $query->where('mime_type', 'not like', 'image/%');
            }
        }

        $media = $query->latest()->paginate(40)->withQueryString();

        return view('cms.media.index', compact('media'));
    }

    public function create()
    {
        return view('cms.media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|max:5120', // Max 5MB per file
        ]);

        $uploadedMedia = [];

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
                $mimeType = $file->getMimeType();
                $size = $file->getSize();

                // Get image dimensions if it's an image
                $metadata = [];
                if (str_starts_with($mimeType, 'image/')) {
                    $imageInfo = @getimagesize($file->getPathname());
                    if ($imageInfo) {
                        $metadata['width'] = $imageInfo[0];
                        $metadata['height'] = $imageInfo[1];
                    }
                }

                $path = $file->storeAs('media', $filename, 'public');

                $media = Media::create([
                    'filename' => $filename,
                    'original_name' => $originalName,
                    'path' => $path,
                    'disk' => 'public',
                    'mime_type' => $mimeType,
                    'size' => $size,
                    'folder' => 'media',
                    'metadata' => $metadata,
                ]);

                $uploadedMedia[] = $media;
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Files uploaded successfully', 'media' => $uploadedMedia]);
        }

        return redirect()->route('cms.media.index')->with('success', 'Media berhasil diunggah.');
    }

    public function update(Request $request, Media $medium)
    {
        $validated = $request->validate([
            'original_name' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
        ]);

        $medium->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Media updated successfully', 'media' => $medium]);
        }

        return back()->with('success', 'Detail media berhasil diperbarui.');
    }

    public function destroy(Request $request, Media $medium)
    {
        if (\Illuminate\Support\Facades\Storage::disk($medium->disk)->exists($medium->path)) {
            \Illuminate\Support\Facades\Storage::disk($medium->disk)->delete($medium->path);
        }

        $medium->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Media deleted successfully']);
        }

        return back()->with('success', 'Media berhasil dihapus.');
    }
}

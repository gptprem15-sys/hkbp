<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsPostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['category', 'author']);

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $posts = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::type('post')->active()->ordered()->get();

        return view('cms.posts.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = Category::type('post')->active()->ordered()->get();
        return view('cms.posts.form', ['post' => new Post(), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'read_time' => 'nullable|string|max:50',
            'featured_image' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['author_id'] = auth()->id();
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['category_id'] = $validated['categories'][0] ?? null;

        if ($validated['status'] === 'published') {
            $validated['published_at'] = $request->input('published_at') ?: now();
        } else {
            $validated['published_at'] = null;
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = \App\Models\Media::storeAndRegister($request->file('featured_image'), 'posts', 'public');
        }

        $post = Post::create($validated);
        $post->categories()->sync($request->categories);

        return redirect()->route('cms.posts.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(Post $post)
    {
        $categories = Category::type('post')->active()->ordered()->get();
        return view('cms.posts.form', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'read_time' => 'nullable|string|max:50',
            'featured_image' => 'nullable|image|max:2048',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['category_id'] = $validated['categories'][0] ?? null;

        if ($validated['status'] === 'published') {
            $validated['published_at'] = $request->input('published_at') ?: ($post->published_at ?: now());
        } else {
            $validated['published_at'] = null;
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = \App\Models\Media::storeAndRegister($request->file('featured_image'), 'posts', 'public');
        }

        $post->update($validated);
        $post->categories()->sync($request->categories);

        return redirect()->route('cms.posts.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('cms.posts.index')->with('success', 'Berita berhasil dihapus.');
    }
}

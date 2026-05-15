<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsCategoryController extends Controller
{
    public function index() {
        $categories = Category::ordered()->paginate(20);
        return view('cms.categories.index', compact('categories'));
    }
    public function create() { return view('cms.categories.form', ['category' => new Category()]); }
    public function store(Request $request) {
        $v = $request->validate(['name' => 'required|string|max:255', 'type' => 'required|in:post,gallery,event', 'description' => 'nullable|string', 'color' => 'nullable|string|max:20', 'is_active' => 'boolean']);
        $v['slug'] = Str::slug($v['name']);
        $v['is_active'] = $request->boolean('is_active');
        $v['sort_order'] = Category::max('sort_order') + 1;
        Category::create($v);
        return redirect()->route('cms.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }
    public function edit(Category $category) { return view('cms.categories.form', compact('category')); }
    public function update(Request $request, Category $category) {
        $v = $request->validate(['name' => 'required|string|max:255', 'type' => 'required|in:post,gallery,event', 'description' => 'nullable|string', 'color' => 'nullable|string|max:20', 'is_active' => 'boolean']);
        $v['is_active'] = $request->boolean('is_active');
        $category->update($v);
        return redirect()->route('cms.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }
    public function destroy(Category $category) { $category->delete(); return redirect()->route('cms.categories.index')->with('success', 'Kategori berhasil dihapus.'); }
}

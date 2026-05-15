<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\ServiceHighlight;
use Illuminate\Http\Request;

class CmsHighlightController extends Controller
{
    public function index() { return view('cms.highlights.index', ['highlights' => ServiceHighlight::ordered()->get()]); }
    public function create() { return view('cms.highlights.form', ['highlight' => new ServiceHighlight()]); }
    public function store(Request $request) {
        $v = $request->validate(['title' => 'required|max:255', 'description' => 'required', 'icon_svg' => 'nullable', 'is_active' => 'boolean']);
        $v['is_active'] = $request->boolean('is_active');
        $v['sort_order'] = ServiceHighlight::max('sort_order') + 1;
        ServiceHighlight::create($v);
        return redirect()->route('cms.highlights.index')->with('success', 'Highlight berhasil ditambahkan.');
    }
    public function edit(ServiceHighlight $highlight) { return view('cms.highlights.form', compact('highlight')); }
    public function update(Request $request, ServiceHighlight $highlight) {
        $v = $request->validate(['title' => 'required|max:255', 'description' => 'required', 'icon_svg' => 'nullable', 'is_active' => 'boolean']);
        $v['is_active'] = $request->boolean('is_active');
        $highlight->update($v);
        return redirect()->route('cms.highlights.index')->with('success', 'Highlight berhasil diperbarui.');
    }
    public function destroy(ServiceHighlight $highlight) { $highlight->delete(); return redirect()->route('cms.highlights.index')->with('success', 'Highlight berhasil dihapus.'); }
}

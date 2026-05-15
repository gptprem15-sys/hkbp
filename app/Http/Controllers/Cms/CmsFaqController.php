<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class CmsFaqController extends Controller
{
    public function index() {
        $faqs = Faq::ordered()->paginate(20);
        return view('cms.faqs.index', compact('faqs'));
    }
    public function create() { return view('cms.faqs.form', ['faq' => new Faq()]); }
    public function store(Request $request) {
        $v = $request->validate(['question' => 'required|string|max:500', 'answer' => 'required|string', 'page' => 'required|in:home,about,gallery', 'is_active' => 'boolean']);
        $v['is_active'] = $request->boolean('is_active');
        $v['sort_order'] = Faq::max('sort_order') + 1;
        Faq::create($v);
        return redirect()->route('cms.faqs.index')->with('success', 'FAQ berhasil ditambahkan.');
    }
    public function edit(Faq $faq) { return view('cms.faqs.form', compact('faq')); }
    public function update(Request $request, Faq $faq) {
        $v = $request->validate(['question' => 'required|string|max:500', 'answer' => 'required|string', 'page' => 'required|in:home,about,gallery', 'is_active' => 'boolean']);
        $v['is_active'] = $request->boolean('is_active');
        $faq->update($v);
        return redirect()->route('cms.faqs.index')->with('success', 'FAQ berhasil diperbarui.');
    }
    public function destroy(Faq $faq) { $faq->delete(); return redirect()->route('cms.faqs.index')->with('success', 'FAQ berhasil dihapus.'); }
}

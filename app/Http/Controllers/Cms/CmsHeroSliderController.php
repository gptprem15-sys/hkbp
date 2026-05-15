<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use Illuminate\Http\Request;

class CmsHeroSliderController extends Controller
{
    public function index() { return view('cms.hero-sliders.index', ['sliders' => HeroSlider::ordered()->get()]); }
    public function create() { return view('cms.hero-sliders.form', ['slider' => new HeroSlider()]); }

    public function store(Request $request) {
        $v = $request->validate([
            'title' => 'required|max:255',
            'subtitle' => 'nullable|max:255',
            'description' => 'nullable',
            'cta_text' => 'nullable|max:100',
            'cta_url' => 'nullable|max:255',
            'cta_text_secondary' => 'nullable|max:100',
            'cta_url_secondary' => 'nullable|max:255',
            'image' => 'nullable|image|max:2048',
        ]);
        $v['is_active'] = $request->boolean('is_active');
        $v['sort_order'] = HeroSlider::max('sort_order') + 1;
        if ($request->hasFile('image')) {
            $v['image'] = \App\Models\Media::storeAndRegister($request->file('image'), 'hero', 'public');
        }
        HeroSlider::create($v);
        return redirect()->route('cms.hero-sliders.index')->with('success', 'Hero banner berhasil ditambahkan.');
    }

    public function edit(HeroSlider $heroSlider) { return view('cms.hero-sliders.form', ['slider' => $heroSlider]); }

    public function update(Request $request, HeroSlider $heroSlider) {
        $v = $request->validate([
            'title' => 'required|max:255',
            'subtitle' => 'nullable|max:255',
            'description' => 'nullable',
            'cta_text' => 'nullable|max:100',
            'cta_url' => 'nullable|max:255',
            'cta_text_secondary' => 'nullable|max:100',
            'cta_url_secondary' => 'nullable|max:255',
            'image' => 'nullable|image|max:2048',
        ]);
        $v['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $v['image'] = \App\Models\Media::storeAndRegister($request->file('image'), 'hero', 'public');
        } elseif ($request->boolean('remove_image')) {
            $v['image'] = null;
        }
        // Don't touch existing image if no new file uploaded and remove_image is false

        $heroSlider->update($v);
        return redirect()->route('cms.hero-sliders.index')->with('success', 'Hero banner berhasil diperbarui.');
    }

    public function destroy(HeroSlider $heroSlider) {
        $heroSlider->delete();
        return redirect()->route('cms.hero-sliders.index')->with('success', 'Hero banner berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Statistic;
use Illuminate\Http\Request;

class CmsStatisticController extends Controller
{
    public function index()
    {
        return view('cms.statistics.index', ['statistics' => Statistic::ordered()->get()]);
    }

    public function create()
    {
        return view('cms.statistics.form', ['statistic' => new Statistic()]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'label' => 'required|max:255',
            'value' => 'required|max:50',
            'page' => 'required|in:home,about',
            'is_active' => 'boolean',
        ]);
        $v['is_active'] = $request->boolean('is_active');
        $v['sort_order'] = Statistic::max('sort_order') + 1;
        Statistic::create($v);
        return redirect()->route('cms.statistics.index')->with('success', 'Statistik berhasil ditambahkan.');
    }

    public function edit(Statistic $statistic)
    {
        return view('cms.statistics.form', compact('statistic'));
    }

    public function update(Request $request, Statistic $statistic)
    {
        $v = $request->validate([
            'label' => 'required|max:255',
            'value' => 'required|max:50',
            'page' => 'required|in:home,about',
            'is_active' => 'boolean',
        ]);
        $v['is_active'] = $request->boolean('is_active');
        $statistic->update($v);
        return redirect()->route('cms.statistics.index')->with('success', 'Statistik berhasil diperbarui.');
    }

    public function destroy(Statistic $statistic)
    {
        $statistic->delete();
        return redirect()->route('cms.statistics.index')->with('success', 'Statistik berhasil dihapus.');
    }
}

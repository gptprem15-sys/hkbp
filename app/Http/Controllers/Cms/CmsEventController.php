<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsEventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('category');
        if ($request->filled('search')) { $query->where('title', 'like', "%{$request->search}%"); }
        if ($request->filled('status')) { $query->where('status', $request->status); }

        $events = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::type('event')->active()->ordered()->get();

        return view('cms.events.index', compact('events', 'categories'));
    }

    public function create()
    {
        $categories = Category::type('event')->active()->ordered()->get();
        return view('cms.events.form', ['event' => new Event(), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'time_label' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published,cancelled',
            'is_recurring' => 'boolean',
            'recurrence_pattern' => 'nullable|string|in:weekly,monthly',
            'image' => 'nullable|image|max:2048',
        ]);
        $v['slug'] = Str::slug($v['title']);
        $v['is_recurring'] = $request->boolean('is_recurring');
        if ($request->hasFile('image')) { $v['image'] = \App\Models\Media::storeAndRegister($request->file('image'), 'events', 'public'); }
        Event::create($v);
        return redirect()->route('cms.events.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $categories = Category::type('event')->active()->ordered()->get();
        return view('cms.events.form', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $v = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'time_label' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published,cancelled',
            'is_recurring' => 'boolean',
            'recurrence_pattern' => 'nullable|string|in:weekly,monthly',
            'image' => 'nullable|image|max:2048',
        ]);
        $v['is_recurring'] = $request->boolean('is_recurring');
        if ($request->hasFile('image')) { $v['image'] = \App\Models\Media::storeAndRegister($request->file('image'), 'events', 'public'); }
        $event->update($v);
        return redirect()->route('cms.events.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('cms.events.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}

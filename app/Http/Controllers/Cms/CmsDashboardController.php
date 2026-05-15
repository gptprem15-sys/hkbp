<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\GalleryItem;
use App\Models\Event;
use App\Models\Faq;
use App\Models\TeamMember;

class CmsDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            ['label' => 'Total Berita', 'value' => Post::count(), 'published' => Post::published()->count(), 'color' => 'blue', 'icon' => 'document'],
            ['label' => 'Galeri', 'value' => GalleryItem::count(), 'published' => GalleryItem::published()->count(), 'color' => 'purple', 'icon' => 'photo'],
            ['label' => 'Kegiatan', 'value' => Event::count(), 'published' => Event::published()->count(), 'color' => 'amber', 'icon' => 'calendar'],
            ['label' => 'FAQ', 'value' => Faq::count(), 'published' => Faq::active()->count(), 'color' => 'emerald', 'icon' => 'question'],
        ];

        $recentPosts = Post::with('category')->latest()->take(5)->get();
        $recentGallery = GalleryItem::with('category')->latest()->take(5)->get();

        return view('cms.dashboard', compact('stats', 'recentPosts', 'recentGallery'));
    }
}

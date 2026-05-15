<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\HeroSlider;
use App\Models\Post;
use App\Models\ServiceHighlight;
use App\Models\Statistic;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $hero = HeroSlider::active()->ordered()->first();
        $highlights = ServiceHighlight::active()->ordered()->get();
        $galleryItems = GalleryItem::published()->with(['category', 'images'])->withCount('images')->ordered()->take(4)->get();
        $posts = Post::latestPublished()->with('category')->take(3)->get();
        $faqs = Faq::active()->page('home')->ordered()->get();

        return view('landing.index', compact(
            'hero', 'highlights', 'galleryItems', 'posts', 'faqs'
        ));
    }

    public function about()
    {
        $team = TeamMember::active()->ordered()->get();
        $stats = Statistic::active()->page('about')->ordered()->get();
        $faqs = Faq::active()->page('about')->ordered()->get();

        return view('landing.about', compact('team', 'stats', 'faqs'));
    }

    public function gallery()
    {
        $items = GalleryItem::published()->with(['category', 'images'])->withCount('images')->ordered()->get();
        $categories = Category::type('gallery')->active()->ordered()
            ->whereHas('galleryItems', fn($q) => $q->published())
            ->get();
        $faqs = Faq::active()->page('gallery')->ordered()->get();

        return view('landing.gallery', compact('categories', 'items', 'faqs'));
    }

    public function galleryDetail($slug)
    {
        $item = GalleryItem::where('slug', $slug)->published()->with(['category', 'images'])->withCount('images')->firstOrFail();

        $relatedItems = GalleryItem::published()
            ->with(['category', 'images'])
            ->withCount('images')
            ->where('id', '!=', $item->id)
            ->when($item->category_id, fn($q) => $q->where('category_id', $item->category_id))
            ->ordered()
            ->take(4)
            ->get();

        return view('landing.gallery-detail', compact('item', 'relatedItems'));
    }

    public function posts()
    {
        $posts = Post::latestPublished()->with('category')->get();
        $categories = Category::type('post')->active()->ordered()
            ->whereHas('posts', fn($q) => $q->published())
            ->get();
        
        return view('landing.posts', compact('categories', 'posts'));
    }

    public function post($slug)
    {
        $post = Post::where('slug', $slug)->published()->with(['category', 'author'])->firstOrFail();
        
        $popularPosts = Post::latestPublished()->with('category')->where('id', '!=', $post->id)->take(4)->get();
        $categories = Category::type('post')->withCount(['posts' => function($q) {
            $q->published();
        }])->active()->ordered()->get();
        
        $nextPost = Post::latestPublished()->where('id', '>', $post->id)->orderBy('id', 'asc')->first();
        $prevPost = Post::latestPublished()->where('id', '<', $post->id)->orderBy('id', 'desc')->first();

        // For "Dokumentasi Ibadah" demo (using first 4 gallery items)
        $galleryPhotos = GalleryItem::published()->with('images')->has('images')->take(4)->get();

        return view('landing.post', compact('post', 'popularPosts', 'categories', 'nextPost', 'prevPost', 'galleryPhotos'));
    }
}

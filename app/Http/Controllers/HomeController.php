<?php

namespace App\Http\Controllers;

use App\Models\CafeEvent;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Product;
use App\Models\StoryPillar;
use App\Models\Testimonial;
use Illuminate\Http\Request;

/** HOME PAGE — http://localhost:8000/ */
class HomeController extends Controller
{
    public function index(Request $request)
    {
        $featuredProducts = Product::with('category')
            ->where('is_available', true)
            ->where('is_featured', true)
            ->limit(4)
            ->get();

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $allProducts = Product::with('category')->where('is_available', true)->get();

        $activeCategoryId = (int) $request->get('menu_cat', $categories->first()?->id ?? 0);

        $aboutPage = Page::where('slug', 'about')->where('is_active', true)->first();
        $pillars = StoryPillar::where('is_active', true)->orderBy('sort_order')->get();
        $coupons = Coupon::where('is_active', true)->latest()->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
        $galleryItems = GalleryItem::where('is_active', true)->orderBy('sort_order')->get();
        $events = CafeEvent::where('is_active', true)->orderBy('sort_order')->get();

        return view('home', compact(
            'featuredProducts',
            'categories',
            'allProducts',
            'activeCategoryId',
            'aboutPage',
            'pillars',
            'coupons',
            'testimonials',
            'galleryItems',
            'events'
        ));
    }
}

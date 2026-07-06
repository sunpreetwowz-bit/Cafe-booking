<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\StoryPillar;

/** ABOUT PAGE — http://localhost:8000/about */
class AboutController extends Controller
{
    public function index()
    {
        $page = Page::where('slug', 'our-story')->where('is_active', true)->first()
            ?? Page::where('slug', 'about')->where('is_active', true)->first();

        $pillars = StoryPillar::where('is_active', true)->orderBy('sort_order')->get();

        return view('about', compact('page', 'pillars'));
    }
}

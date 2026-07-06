<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;

/** GALLERY PAGE — http://localhost:8000/gallery */
class GalleryController extends Controller
{
    public function index()
    {
        $items = GalleryItem::where('is_active', true)->orderBy('sort_order')->get();

        return view('gallery', compact('items'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/** MENU PAGE — http://localhost:8000/menu */
class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        $query = Product::with('category')->where('is_available', true);

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $products = $query->orderBy('name')->get();

        return view('menu', [
            'categories' => $categories,
            'products' => $products,
            'activeCategory' => $request->get('category', 'all'),
            'search' => $request->get('search', ''),
        ]);
    }
}

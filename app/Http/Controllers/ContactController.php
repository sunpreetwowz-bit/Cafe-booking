<?php

namespace App\Http\Controllers;

use App\Models\ContactItem;

/** CONTACT PAGE — http://localhost:8000/contact */
class ContactController extends Controller
{
    public function index()
    {
        $items = ContactItem::where('is_active', true)->orderBy('sort_order')->get();

        return view('contact', [
            'cards' => $items->where('type', '!=', 'hours'),
            'hours' => $items->where('type', 'hours'),
        ]);
    }
}

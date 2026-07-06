<?php

namespace App\Http\Controllers;

use App\Models\CafeEvent;

/** EVENTS PAGE — http://localhost:8000/events */
class EventsController extends Controller
{
    public function index()
    {
        $events = CafeEvent::where('is_active', true)->orderBy('sort_order')->get();

        return view('events', compact('events'));
    }
}

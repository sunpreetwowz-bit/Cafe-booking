<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

/** RESERVATIONS — http://localhost:8000/reservations */
class ReservationController extends Controller
{
    public function index()
    {
        return view('reservations');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'guests' => 'required|integer|min:1|max:20',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);

        $data['user_id'] = auth()->id();

        Reservation::create($data);

        return redirect('/reservations/success');
    }

    public function success()
    {
        return view('reservations-success');
    }
}

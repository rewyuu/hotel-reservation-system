<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $rooms = Room::where('is_available', true)->get();
        return view('reservation', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id'   => 'required|exists:rooms,id',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests'    => 'required|integer|min:1',
            'notes'     => 'nullable|string',
        ]);

        Reservation::create([
            'user_id'   => auth()->id(),
            'room_id'   => $request->room_id,
            'check_in'  => $request->check_in,
            'check_out' => $request->check_out,
            'guests'    => $request->guests,
            'notes'     => $request->notes,
            'status'    => 'pending',
        ]);

        return redirect('/dashboard')->with('success', 'JUDGEMENT HAS BEEN PASSED! Your reservation is pending.');
    }
}
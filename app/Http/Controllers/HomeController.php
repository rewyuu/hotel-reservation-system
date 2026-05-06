<?php

namespace App\Http\Controllers;

use App\Models\Room;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = Room::where('is_available', true)->get();
        return view('home', compact('rooms'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function dashboard()
    {
        $reservations = auth()->user()->reservations()->with('room')->get();
        return view('dashboard', compact('reservations'));
    }
}
<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Child;
use App\Models\Vaccine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Show booking form
    public function create()
    {
        $children  = Child::where('user_id', Auth::id())->get();
        $vaccines  = Vaccine::where('status', 'available')->get();
        $hospitals = User::where('role', 'hospital')->get();
        return view('parent.bookings.create', compact('children', 'vaccines', 'hospitals'));
    }

    // Save booking
    public function store(Request $request)
    {
        $request->validate([
            'child_id'     => 'required|exists:children,id',
            'vaccine_id'   => 'required|exists:vaccines,id',
            'hospital_id'  => 'required|exists:users,id',
            'booking_date' => 'required|date|after:today',
        ]);

        Booking::create([
            'user_id'      => Auth::id(),
            'child_id'     => $request->child_id,
            'vaccine_id'   => $request->vaccine_id,
            'hospital_id'  => $request->hospital_id,
            'booking_date' => $request->booking_date,
            'status'       => 'pending',
        ]);

        return redirect()->route('parent.bookings.index')
                         ->with('success', 'Booking made successfully!');
    }

    // Show all bookings
    public function index()
    {
        $bookings = Booking::with(['child', 'vaccine', 'hospital'])
                           ->where('user_id', Auth::id())
                           ->get();
        return view('parent.bookings.index', compact('bookings'));
    }
}
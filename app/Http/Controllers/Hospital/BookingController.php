<?php

namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Show all bookings for this hospital
    public function index()
    {
        $bookings = Booking::with(['child', 'vaccine', 'parent'])
                           ->where('hospital_id', Auth::id())
                           ->get();
        return view('hospital.bookings.index', compact('bookings'));
    }

    // Show update vaccination page
    public function vaccination()
    {
        $bookings = Booking::with(['child', 'vaccine', 'parent'])
                           ->where('hospital_id', Auth::id())
                           ->where('status', 'pending')
                           ->get();
        return view('hospital.vaccination.index', compact('bookings'));
    }

    // Update vaccination status
    public function updateStatus($id, $status)
    {
        $booking = Booking::where('id', $id)
                          ->where('hospital_id', Auth::id())
                          ->firstOrFail();

        $booking->update(['status' => $status]);

        return redirect()->back()
                         ->with('success', 'Vaccination status updated successfully!');
    }
}
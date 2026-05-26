<?php

namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class HospitalController extends Controller
{
    public function dashboard()
    {
        $totalBookings  = Booking::where('hospital_id', Auth::id())->count();
        $vaccinated     = Booking::where('hospital_id', Auth::id())->where('status', 'vaccinated')->count();
        $pending        = Booking::where('hospital_id', Auth::id())->where('status', 'pending')->count();
        $notVaccinated  = Booking::where('hospital_id', Auth::id())->where('status', 'not_vaccinated')->count();

        return view('hospital.dashboard', compact(
            'totalBookings',
            'vaccinated',
            'pending',
            'notVaccinated'
        ));
    }
}
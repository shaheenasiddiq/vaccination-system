<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Child;
use App\Models\VaccinationRequest;
use Illuminate\Support\Facades\Auth;

class ParentController extends Controller
{
    public function dashboard()
    {
        $totalChildren  = Child::where('user_id', Auth::id())->count();
        $vaccinated     = Booking::where('user_id', Auth::id())->where('status', 'vaccinated')->count();
        $upcoming       = Booking::where('user_id', Auth::id())->where('status', 'pending')->count();
        $pendingRequest = VaccinationRequest::where('user_id', Auth::id())->where('status', 'pending')->count();

        return view('parent.dashboard', compact(
            'totalChildren',
            'vaccinated',
            'upcoming',
            'pendingRequest'
        ));
    }
}
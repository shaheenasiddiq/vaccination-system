<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Child;
use App\Models\Booking;
use App\Models\VaccinationRequest;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalChildren  = Child::count();
        $totalHospitals = User::where('role', 'hospital')->count();
        $totalParents   = User::where('role', 'parent')->count();
        $pendingRequests = VaccinationRequest::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalChildren',
            'totalHospitals',
            'totalParents',
            'pendingRequests'
        ));
    }
}
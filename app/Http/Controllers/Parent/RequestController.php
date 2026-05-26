<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\VaccinationRequest;
use App\Models\Child;
use App\Models\Vaccine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    // Show all requests
    public function index()
    {
        $requests = VaccinationRequest::with(['child', 'vaccine', 'hospital'])
                                      ->where('user_id', Auth::id())
                                      ->get();
        return view('parent.requests.index', compact('requests'));
    }

    // Show create request form
    public function create()
    {
        $children  = Child::where('user_id', Auth::id())->get();
        $vaccines  = Vaccine::where('status', 'available')->get();
        $hospitals = User::where('role', 'hospital')->get();
        return view('parent.requests.create', compact('children', 'vaccines', 'hospitals'));
    }

    // Save request
    public function store(Request $request)
    {
        $request->validate([
            'child_id'    => 'required|exists:children,id',
            'vaccine_id'  => 'required|exists:vaccines,id',
            'hospital_id' => 'required|exists:users,id',
            'notes'       => 'nullable|string',
        ]);

        VaccinationRequest::create([
            'user_id'     => Auth::id(),
            'child_id'    => $request->child_id,
            'vaccine_id'  => $request->vaccine_id,
            'hospital_id' => $request->hospital_id,
            'notes'       => $request->notes,
            'status'      => 'pending',
        ]);

        return redirect()->route('parent.requests.index')
                         ->with('success', 'Request submitted successfully!');
    }
}
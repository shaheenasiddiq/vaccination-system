<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VaccinationRequest;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    // Show all requests
    public function index()
    {
        $requests = VaccinationRequest::with(['parent', 'hospital', 'child', 'vaccine'])->get();
        return view('admin.requests.index', compact('requests'));
    }

    // Approve request
    public function approve($id)
    {
        $request = VaccinationRequest::findOrFail($id);
        $request->update(['status' => 'approved']);

        return redirect()->route('admin.requests.index')
                         ->with('success', 'Request approved successfully!');
    }

    // Reject request
    public function reject($id)
    {
        $request = VaccinationRequest::findOrFail($id);
        $request->update(['status' => 'rejected']);

        return redirect()->route('admin.requests.index')
                         ->with('success', 'Request rejected successfully!');
    }
}
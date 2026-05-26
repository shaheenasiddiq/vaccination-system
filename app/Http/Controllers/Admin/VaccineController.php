<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vaccine;
use Illuminate\Http\Request;

class VaccineController extends Controller
{
    // Show all vaccines
    public function index()
    {
        $vaccines = Vaccine::all();
        return view('admin.vaccines.index', compact('vaccines'));
    }

    // Show create vaccine form
    public function create()
    {
        return view('admin.vaccines.create');
    }

    // Save new vaccine
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'description'           => 'nullable|string',
            'recommended_age_months'=> 'required|integer',
            'status'                => 'required|in:available,unavailable',
        ]);

        Vaccine::create($request->all());

        return redirect()->route('admin.vaccines.index')
                         ->with('success', 'Vaccine added successfully!');
    }

    // Show edit vaccine form
    public function edit($id)
    {
        $vaccine = Vaccine::findOrFail($id);
        return view('admin.vaccines.edit', compact('vaccine'));
    }

    // Update vaccine
    public function update(Request $request, $id)
    {
        $vaccine = Vaccine::findOrFail($id);

        $request->validate([
            'name'                  => 'required|string|max:255',
            'description'           => 'nullable|string',
            'recommended_age_months'=> 'required|integer',
            'status'                => 'required|in:available,unavailable',
        ]);

        $vaccine->update($request->all());

        return redirect()->route('admin.vaccines.index')
                         ->with('success', 'Vaccine updated successfully!');
    }

    // Delete vaccine
    public function destroy($id)
    {
        $vaccine = Vaccine::findOrFail($id);
        $vaccine->delete();

        return redirect()->route('admin.vaccines.index')
                         ->with('success', 'Vaccine deleted successfully!');
    }
}
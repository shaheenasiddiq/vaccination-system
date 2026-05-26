<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HospitalManagementController extends Controller
{
    // Show all hospitals
    public function index()
    {
        $hospitals = User::where('role', 'hospital')->get();
        return view('admin.hospitals.index', compact('hospitals'));
    }

    // Show create hospital form
    public function create()
    {
        return view('admin.hospitals.create');
    }

    // Save new hospital
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'hospital',
        ]);

        return redirect()->route('admin.hospitals.index')
                         ->with('success', 'Hospital added successfully!');
    }

    // Show edit hospital form
    public function edit($id)
    {
        $hospital = User::findOrFail($id);
        return view('admin.hospitals.edit', compact('hospital'));
    }

    // Update hospital
    public function update(Request $request, $id)
    {
        $hospital = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $hospital->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.hospitals.index')
                         ->with('success', 'Hospital updated successfully!');
    }

    // Delete hospital
    public function destroy($id)
    {
        $hospital = User::findOrFail($id);
        $hospital->delete();

        return redirect()->route('admin.hospitals.index')
                         ->with('success', 'Hospital deleted successfully!');
    }
}
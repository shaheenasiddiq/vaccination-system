<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChildController extends Controller
{
    // Show all children of logged in parent
    public function index()
    {
        $children = Child::where('user_id', Auth::id())->get();
        return view('parent.children.index', compact('children'));
    }

    // Show create child form
    public function create()
    {
        return view('parent.children.create');
    }

    // Save new child
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|in:male,female',
            'blood_group'   => 'nullable|string|max:10',
        ]);

        Child::create([
            'user_id'       => Auth::id(),
            'name'          => $request->name,
            'date_of_birth' => $request->date_of_birth,
            'gender'        => $request->gender,
            'blood_group'   => $request->blood_group,
        ]);

        return redirect()->route('parent.children.index')
                         ->with('success', 'Child added successfully!');
    }

    // Show edit child form
    public function edit($id)
    {
        $child = Child::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('parent.children.edit', compact('child'));
    }

    // Update child
    public function update(Request $request, $id)
    {
        $child = Child::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name'          => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|in:male,female',
            'blood_group'   => 'nullable|string|max:10',
        ]);

        $child->update($request->all());

        return redirect()->route('parent.children.index')
                         ->with('success', 'Child updated successfully!');
    }

    // Delete child
    public function destroy($id)
    {
        $child = Child::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $child->delete();

        return redirect()->route('parent.children.index')
                         ->with('success', 'Child deleted successfully!');
    }
}
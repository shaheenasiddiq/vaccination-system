<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;

class ChildController extends Controller
{
    // Show all children
    public function index()
    {
        $children = Child::with('parent')->get();
        return view('admin.children.index', compact('children'));
    }
}
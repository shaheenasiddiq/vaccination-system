<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\Vaccine;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $children = Child::where('user_id', Auth::id())->get();
        $vaccines = Vaccine::where('status', 'available')->get();

        return view('parent.schedule.index', compact('children', 'vaccines'));
    }
}
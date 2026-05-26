<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $children = Child::where('user_id', Auth::id())->get();

        $query = Booking::with(['child', 'vaccine', 'hospital'])
                        ->where('user_id', Auth::id());

        if($request->date) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings      = $query->get();
        $totalBookings = $bookings->count();
        $vaccinated    = $bookings->where('status', 'vaccinated')->count();
        $pending       = $bookings->where('status', 'pending')->count();
        $notVaccinated = $bookings->where('status', 'not_vaccinated')->count();

        return view('parent.reports.index', compact(
            'children',
            'bookings',
            'totalBookings',
            'vaccinated',
            'pending',
            'notVaccinated'
        ));
    }

    public function downloadPdf(Request $request)
    {
        $query = Booking::with(['child', 'vaccine', 'hospital'])
                        ->where('user_id', Auth::id());

        if($request->date) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings      = $query->get();
        $totalBookings = $bookings->count();
        $vaccinated    = $bookings->where('status', 'vaccinated')->count();
        $pending       = $bookings->where('status', 'pending')->count();
        $notVaccinated = $bookings->where('status', 'not_vaccinated')->count();

        $dompdf = new \Dompdf\Dompdf();
        $html = view('parent.reports.pdf', compact(
            'bookings',
            'totalBookings',
            'vaccinated',
            'pending',
            'notVaccinated'
        ))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream('my-vaccination-report.pdf');
    }
}
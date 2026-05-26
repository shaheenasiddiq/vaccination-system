<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['parent', 'child', 'vaccine', 'hospital']);

        if($request->date) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings      = $query->get();
        $totalBookings = $bookings->count();
        $vaccinated    = $bookings->where('status', 'vaccinated')->count();
        $pending       = $bookings->where('status', 'pending')->count();
        $notVaccinated = $bookings->where('status', 'not_vaccinated')->count();

        return view('admin.reports.index', compact(
            'bookings',
            'totalBookings',
            'vaccinated',
            'pending',
            'notVaccinated'
        ));
    }

    public function downloadPdf(Request $request)
    {
        $query = Booking::with(['parent', 'child', 'vaccine', 'hospital']);

        if($request->date) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings      = $query->get();
        $totalBookings = $bookings->count();
        $vaccinated    = $bookings->where('status', 'vaccinated')->count();
        $pending       = $bookings->where('status', 'pending')->count();
        $notVaccinated = $bookings->where('status', 'not_vaccinated')->count();

        $dompdf = new \Dompdf\Dompdf();
        $html = view('admin.reports.pdf', compact(
            'bookings',
            'totalBookings',
            'vaccinated',
            'pending',
            'notVaccinated'
        ))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream('vaccination-report.pdf');
    }
}
@extends('adminlte::page')

@section('title', 'Update Vaccination | VacciTrack')

@section('content_header')
    <h1>Update Vaccination Status</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Pending Vaccinations</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Parent</th>
                        <th>Child</th>
                        <th>Vaccine</th>
                        <th>Booking Date</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $booking->parent->name }}</td>
                            <td>{{ $booking->child->name }}</td>
                            <td>{{ $booking->vaccine->name }}</td>
                            <td>{{ $booking->booking_date }}</td>
                            <td>
                                <a href="{{ route('hospital.bookings.status', [$booking->id, 'vaccinated']) }}"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Mark as Vaccinated?')">
                                    <i class="fas fa-check"></i> Vaccinated
                                </a>
                                <a href="{{ route('hospital.bookings.status', [$booking->id, 'not_vaccinated']) }}"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Mark as Not Vaccinated?')">
                                    <i class="fas fa-times"></i> Not Vaccinated
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No pending vaccinations!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
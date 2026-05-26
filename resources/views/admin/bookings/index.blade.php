@extends('adminlte::page')

@section('title', 'View Bookings | VacciTrack')

@section('content_header')
    <h1>View All Bookings</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Parent</th>
                        <th>Child</th>
                        <th>Vaccine</th>
                        <th>Hospital</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $booking->parent->name }}</td>
                            <td>{{ $booking->child->name }}</td>
                            <td>{{ $booking->vaccine->name }}</td>
                            <td>{{ $booking->hospital->name }}</td>
                            <td>{{ $booking->booking_date }}</td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($booking->status == 'vaccinated')
                                    <span class="badge badge-success">Vaccinated</span>
                                @else
                                    <span class="badge badge-danger">Not Vaccinated</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No bookings found!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
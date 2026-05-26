@extends('adminlte::page')

@section('title', 'View Bookings | VacciTrack')

@section('content_header')
    <h1>View Bookings</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Parent</th>
                        <th>Child</th>
                        <th>Vaccine</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th>Actions</th>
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
                                @if($booking->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($booking->status == 'vaccinated')
                                    <span class="badge badge-success">Vaccinated</span>
                                @else
                                    <span class="badge badge-danger">Not Vaccinated</span>
                                @endif
                            </td>
                            <td>
                                @if($booking->status == 'pending')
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
                                @else
                                    <span class="text-muted">Status Updated</span>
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
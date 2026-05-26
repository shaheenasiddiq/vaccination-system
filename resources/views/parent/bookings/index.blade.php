@extends('adminlte::page')

@section('title', 'My Bookings | VacciTrack')

@section('content_header')
    <h1>My Bookings</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('parent.bookings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Book Hospital
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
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
                            <td colspan="6" class="text-center">No bookings yet!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
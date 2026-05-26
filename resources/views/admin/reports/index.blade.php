@extends('adminlte::page')

@section('title', 'Reports | VacciTrack')

@section('content_header')
    <h1>Vaccination Reports</h1>
@stop

@section('content')
    {{-- Filter by Date --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Filter Reports</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="form-inline">
                <div class="form-group mr-3">
                    <label class="mr-2">Filter by Date:</label>
                    <input type="date" name="date" class="form-control"
                           value="{{ request('date') }}">
                </div>
                <button type="submit" class="btn btn-primary mr-2">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times"></i> Clear
                </a>
                <a href="{{ route('admin.reports.pdf', request()->query()) }}"
                   class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </a>
            </form>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalBookings }}</h3>
                    <p>Total Bookings</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $vaccinated }}</h3>
                    <p>Vaccinated</p>
                </div>
                <div class="icon"><i class="fas fa-syringe"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $pending }}</h3>
                    <p>Pending</p>
                </div>
                <div class="icon"><i class="fas fa-clock"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $notVaccinated }}</h3>
                    <p>Not Vaccinated</p>
                </div>
                <div class="icon"><i class="fas fa-times-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Bookings Table --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detailed Report</h3>
        </div>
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
                            <td colspan="7" class="text-center">No reports found!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
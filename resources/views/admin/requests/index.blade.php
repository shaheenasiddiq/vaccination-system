@extends('adminlte::page')

@section('title', 'Approve Requests | VacciTrack')

@section('content_header')
    <h1>Approve / Reject Requests</h1>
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
                        <th>Hospital</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $request->parent->name }}</td>
                            <td>{{ $request->child->name }}</td>
                            <td>{{ $request->vaccine->name }}</td>
                            <td>{{ $request->hospital->name }}</td>
                            <td>
                                @if($request->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($request->status == 'approved')
                                    <span class="badge badge-success">Approved</span>
                                @else
                                    <span class="badge badge-danger">Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($request->status == 'pending')
                                    <a href="{{ route('admin.requests.approve', $request->id) }}"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Approve this request?')">
                                        <i class="fas fa-check"></i> Approve
                                    </a>
                                    <a href="{{ route('admin.requests.reject', $request->id) }}"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Reject this request?')">
                                        <i class="fas fa-times"></i> Reject
                                    </a>
                                @else
                                    <span class="text-muted">No actions</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No requests found!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
@extends('adminlte::page')

@section('title', 'Manage Vaccines | VacciTrack')

@section('content_header')
    <h1>Manage Vaccines</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.vaccines.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Vaccine
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Recommended Age</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vaccines as $vaccine)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $vaccine->name }}</td>
                            <td>{{ $vaccine->description ?? 'N/A' }}</td>
                            <td>{{ $vaccine->recommended_age_months }} months</td>
                            <td>
                                @if($vaccine->status == 'available')
                                    <span class="badge badge-success">Available</span>
                                @else
                                    <span class="badge badge-danger">Unavailable</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.vaccines.edit', $vaccine->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.vaccines.destroy', $vaccine->id) }}" 
                                      method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No vaccines found!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
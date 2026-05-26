@extends('adminlte::page')

@section('title', 'My Children | VacciTrack')

@section('content_header')
    <h1>My Children</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('parent.children.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Child
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($children as $child)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $child->name }}</td>
                            <td>{{ $child->date_of_birth }}</td>
                            <td>{{ ucfirst($child->gender) }}</td>
                            <td>{{ $child->blood_group ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('parent.children.edit', $child->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('parent.children.destroy', $child->id) }}"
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
                            <td colspan="6" class="text-center">No children added yet!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
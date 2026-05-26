@extends('adminlte::page')

@section('title', 'View Children | VacciTrack')

@section('content_header')
    <h1>View All Children</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Child Name</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                        <th>Parent Name</th>
                        <th>Parent Email</th>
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
                            <td>{{ $child->parent->name }}</td>
                            <td>{{ $child->parent->email }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No children found!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
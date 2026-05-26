@extends('adminlte::page')

@section('title', 'Vaccination Schedule | VacciTrack')

@section('content_header')
    <h1>Vaccination Schedule</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recommended Vaccines for Your Children</h3>
        </div>
        <div class="card-body">
            @forelse($children as $child)
                @php
                    $ageInMonths = \Carbon\Carbon::parse($child->date_of_birth)->diffInMonths(now());
                @endphp
                <div class="card card-primary mb-3">
                    <div class="card-header">
                        <h4>{{ $child->name }} — Age: {{ $ageInMonths }} months</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Vaccine Name</th>
                                    <th>Recommended Age</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vaccines as $vaccine)
                                    <tr>
                                        <td>{{ $vaccine->name }}</td>
                                        <td>{{ $vaccine->recommended_age_months }} months</td>
                                        <td>
                                            @if($ageInMonths >= $vaccine->recommended_age_months)
                                                <span class="badge badge-success">Due</span>
                                            @else
                                                <span class="badge badge-warning">Upcoming</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">No vaccines available!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="alert alert-warning">
                    No children added yet! 
                    <a href="{{ route('parent.children.create') }}">Add a child first</a>
                </div>
            @endforelse
        </div>
    </div>
@stop
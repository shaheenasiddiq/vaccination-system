@extends('adminlte::page')

@section('title', 'Parent Dashboard | VacciTrack')

@section('content_header')
    <h1>Parent Dashboard</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalChildren }}</h3>
                    <p>My Children</p>
                </div>
                <div class="icon">
                    <i class="fas fa-child"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $vaccinated }}</h3>
                    <p>Vaccinations Done</p>
                </div>
                <div class="icon">
                    <i class="fas fa-syringe"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $upcoming }}</h3>
                    <p>Upcoming Vaccinations</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $pendingRequest }}</h3>
                    <p>Pending Requests</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Logout Button --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
    <button onclick="document.getElementById('logout-form').submit();" class="btn btn-danger">
        <i class="fas fa-power-off"></i> Logout
    </button>
@stop
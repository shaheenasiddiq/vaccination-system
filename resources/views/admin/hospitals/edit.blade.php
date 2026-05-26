@extends('adminlte::page')

@section('title', 'Edit Hospital | VacciTrack')

@section('content_header')
    <h1>Edit Hospital</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.hospitals.update', $hospital->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Hospital Name</label>
                    <input type="text" name="name" class="form-control" 
                           value="{{ old('name', $hospital->name) }}" required>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="{{ old('email', $hospital->email) }}" required>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Hospital
                </button>
                <a href="{{ route('admin.hospitals.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </form>
        </div>
    </div>
@stop
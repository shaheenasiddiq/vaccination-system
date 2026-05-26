@extends('adminlte::page')

@section('title', 'Edit Vaccine | VacciTrack')

@section('content_header')
    <h1>Edit Vaccine</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.vaccines.update', $vaccine->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Vaccine Name</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $vaccine->name) }}" required>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control">{{ old('description', $vaccine->description) }}</textarea>
                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Recommended Age (in months)</label>
                    <input type="number" name="recommended_age_months" class="form-control"
                           value="{{ old('recommended_age_months', $vaccine->recommended_age_months) }}" required>
                    @error('recommended_age_months')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="available" {{ $vaccine->status == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="unavailable" {{ $vaccine->status == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                    </select>
                    @error('status')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Vaccine
                </button>
                <a href="{{ route('admin.vaccines.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </form>
        </div>
    </div>
@stop
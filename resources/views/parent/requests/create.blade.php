@extends('adminlte::page')

@section('title', 'New Request | VacciTrack')

@section('content_header')
    <h1>New Vaccination Request</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('parent.requests.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Select Child</label>
                    <select name="child_id" class="form-control" required>
                        <option value="">-- Select Child --</option>
                        @foreach($children as $child)
                            <option value="{{ $child->id }}" {{ old('child_id') == $child->id ? 'selected' : '' }}>
                                {{ $child->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('child_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Select Vaccine</label>
                    <select name="vaccine_id" class="form-control" required>
                        <option value="">-- Select Vaccine --</option>
                        @foreach($vaccines as $vaccine)
                            <option value="{{ $vaccine->id }}" {{ old('vaccine_id') == $vaccine->id ? 'selected' : '' }}>
                                {{ $vaccine->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('vaccine_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Select Hospital</label>
                    <select name="hospital_id" class="form-control" required>
                        <option value="">-- Select Hospital --</option>
                        @foreach($hospitals as $hospital)
                            <option value="{{ $hospital->id }}" {{ old('hospital_id') == $hospital->id ? 'selected' : '' }}>
                                {{ $hospital->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('hospital_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Notes (Optional)</label>
                    <textarea name="notes" class="form-control" rows="3"
                              placeholder="Any special notes or requests...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Submit Request
                </button>
                <a href="{{ route('parent.requests.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </form>
        </div>
    </div>
@stop
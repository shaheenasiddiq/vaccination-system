@extends('adminlte::page')

@section('title', 'Edit Child | VacciTrack')

@section('content_header')
    <h1>Edit Child</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('parent.children.update', $child->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Child Name</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $child->name) }}" required>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control"
                           value="{{ old('date_of_birth', $child->date_of_birth) }}" required>
                    @error('date_of_birth')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="">-- Select Gender --</option>
                        <option value="male" {{ $child->gender == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ $child->gender == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Blood Group</label>
                    <select name="blood_group" class="form-control">
                        <option value="">-- Select Blood Group --</option>
                        <option value="A+" {{ $child->blood_group == 'A+' ? 'selected' : '' }}>A+</option>
                        <option value="A-" {{ $child->blood_group == 'A-' ? 'selected' : '' }}>A-</option>
                        <option value="B+" {{ $child->blood_group == 'B+' ? 'selected' : '' }}>B+</option>
                        <option value="B-" {{ $child->blood_group == 'B-' ? 'selected' : '' }}>B-</option>
                        <option value="O+" {{ $child->blood_group == 'O+' ? 'selected' : '' }}>O+</option>
                        <option value="O-" {{ $child->blood_group == 'O-' ? 'selected' : '' }}>O-</option>
                        <option value="AB+" {{ $child->blood_group == 'AB+' ? 'selected' : '' }}>AB+</option>
                        <option value="AB-" {{ $child->blood_group == 'AB-' ? 'selected' : '' }}>AB-</option>
                    </select>
                    @error('blood_group')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Child
                </button>
                <a href="{{ route('parent.children.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </form>
        </div>
    </div>
@stop
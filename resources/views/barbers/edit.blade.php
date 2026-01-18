@extends('layouts.app')

@section('title', 'Edit Barber')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Edit Barber</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('barbers.update', $barber) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="barber_name" class="form-label">Nama Barber *</label>
                        <input type="text" class="form-control" id="barber_name" name="barber_name" value="{{ old('barber_name', $barber->barber_name) }}" required>
                        @error('barber_name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="skill_level" class="form-label">Skill Level</label>
                        <input type="text" class="form-control" id="skill_level" name="skill_level" value="{{ old('skill_level', $barber->skill_level) }}" placeholder="Contoh: Senior, Junior, Master">
                        @error('skill_level')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('barbers.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Data Barber')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Barber</h2>
            <a href="{{ route('barbers.create') }}" class="btn btn-primary">+ Tambah Barber</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barber</th>
                                <th>Skill Level</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barbers as $index => $barber)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $barber->barber_name }}</td>
                                    <td>{{ $barber->skill_level ?: '-' }}</td>
                                    <td>{{ $barber->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('barbers.edit', $barber) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('barbers.destroy', $barber) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data barber</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

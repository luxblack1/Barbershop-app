@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Dashboard</h2>
        <p class="text-muted">Ringkasan data booking barbershop</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Pelanggan</h5>
                <h2>{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Total Barber</h5>
                <h2>{{ $totalBarbers }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Total Booking</h5>
                <h2>{{ $totalBookings }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Booking Hari Ini</h5>
                <h2>{{ $todayBookingsCount }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Status Booking Hari Ini</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-4 text-center">
                        <h4 class="text-warning">{{ $waitingCount }}</h4>
                        <small>Menunggu</small>
                    </div>
                    <div class="col-4 text-center">
                        <h4 class="text-success">{{ $completedCount }}</h4>
                        <small>Selesai</small>
                    </div>
                    <div class="col-4 text-center">
                        <h4 class="text-danger">{{ $cancelledCount }}</h4>
                        <small>Batal</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Booking Hari Ini</h5>
            </div>
            <div class="card-body">
                @if($todayBookings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Pelanggan</th>
                                    <th>Barber</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayBookings as $booking)
                                    <tr>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->barber->barber_name }}</td>
                                        <td>{{ $booking->booking_time }}</td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status == 'menunggu' ? 'warning' : ($booking->status == 'selesai' ? 'success' : 'danger') }}">
                                                {{ $booking->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Tidak ada booking hari ini</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

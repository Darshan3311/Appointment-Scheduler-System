@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="py-4">
    <h2 class="mb-4">
        <i class="fas fa-tachometer-alt me-2"></i>
        Dashboard Overview
    </h2>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Appointments</h6>
                            <h3 class="mb-0">{{ $totalAppointments }}</h3>
                        </div>
                        <div class="text-primary" style="font-size: 2.5rem;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Active Providers</h6>
                            <h3 class="mb-0">{{ $totalProviders }}</h3>
                        </div>
                        <div class="text-success" style="font-size: 2.5rem;">
                            <i class="fas fa-user-md"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Active Services</h6>
                            <h3 class="mb-0">{{ $totalServices }}</h3>
                        </div>
                        <div class="text-info" style="font-size: 2.5rem;">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Today's Appointments</h6>
                            <h3 class="mb-0">{{ $todayAppointments }}</h3>
                        </div>
                        <div class="text-warning" style="font-size: 2.5rem;">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('admin.providers') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-user-md me-2"></i>Manage Providers
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.services') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-concierge-bell me-2"></i>Manage Services
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.timeslots') }}" class="btn btn-outline-info w-100">
                                <i class="fas fa-clock me-2"></i>Manage Time Slots
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.appointments') }}" class="btn btn-outline-warning w-100">
                                <i class="fas fa-calendar-alt me-2"></i>View Appointments
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Recent Appointments</h5>
        </div>
        <div class="card-body">
            @if($recentAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Provider</th>
                                <th>Service</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAppointments as $appointment)
                            <tr>
                                <td>#{{ $appointment->id }}</td>
                                <td>{{ $appointment->user->name }}</td>
                                <td>{{ $appointment->provider->name }}</td>
                                <td>{{ $appointment->service->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }}</td>
                                <td>
                                    @if($appointment->status === 'confirmed')
                                        <span class="badge bg-primary">Confirmed</span>
                                    @elseif($appointment->status === 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-success">Completed</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                    <p>No recent appointments</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

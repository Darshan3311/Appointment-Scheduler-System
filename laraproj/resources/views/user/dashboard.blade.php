@extends('layouts.app')

@section('title', 'Dashboard - Appointment Booking')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-tachometer-alt text-primary me-2"></i>
            Welcome, {{ $user->name }}
        </h2>
        <a href="{{ route('book.appointment') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Book New Appointment
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Upcoming</h6>
                            <h3 class="mb-0">{{ $upcomingCount }}</h3>
                        </div>
                        <div class="text-primary" style="font-size: 2.5rem;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Completed</h6>
                            <h3 class="mb-0">{{ $completedCount }}</h3>
                        </div>
                        <div class="text-success" style="font-size: 2.5rem;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Cancelled</h6>
                            <h3 class="mb-0">{{ $cancelledCount }}</h3>
                        </div>
                        <div class="text-danger" style="font-size: 2.5rem;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">My Appointments</h5>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm btn-outline-primary active" onclick="filterAppointments('all')">All</button>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="filterAppointments('upcoming')">Upcoming</button>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="filterAppointments('past')">Past</button>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($appointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Provider</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="appointmentsTableBody">
                            @foreach($appointments as $appointment)
                            <tr data-date="{{ $appointment->appointment_date }}" data-status="{{ $appointment->status }}">
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }}</td>
                                <td>
                                    <i class="fas fa-user-md text-primary me-1"></i>
                                    {{ $appointment->provider->name }}
                                </td>
                                <td>{{ $appointment->service->name }}</td>
                                <td>
                                    @if($appointment->status === 'confirmed')
                                        <span class="badge bg-primary">Confirmed</span>
                                    @elseif($appointment->status === 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-success">Completed</span>
                                    @endif
                                </td>
                                <td>
                                    @if($appointment->status === 'confirmed')
                                        <button class="btn btn-sm btn-danger" onclick="cancelAppointment({{ $appointment->id }})">
                                            <i class="fas fa-times me-1"></i>Cancel
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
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
                    <p>No appointments found</p>
                    <a href="{{ route('book.appointment') }}" class="btn btn-primary">Book Your First Appointment</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function filterAppointments(filter) {
    const rows = document.querySelectorAll('#appointmentsTableBody tr');
    const today = new Date().toISOString().split('T')[0];
    
    rows.forEach(row => {
        const date = row.getAttribute('data-date');
        const status = row.getAttribute('data-status');
        
        if (filter === 'all') {
            row.style.display = '';
        } else if (filter === 'upcoming') {
            row.style.display = (date >= today && status === 'confirmed') ? '' : 'none';
        } else if (filter === 'past') {
            row.style.display = (date < today || status !== 'confirmed') ? '' : 'none';
        }
    });
    
    // Update active button
    document.querySelectorAll('.btn-group button').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
}

async function cancelAppointment(id) {
    if (!confirm('Are you sure you want to cancel this appointment?')) {
        return;
    }
    
    try {
        const response = await fetch(`/api/appointments/${id}/cancel`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Appointment cancelled successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showAlert(data.error, 'danger');
        }
    } catch (error) {
        showAlert('Failed to cancel appointment', 'danger');
    }
}
</script>
@endsection

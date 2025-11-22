

<?php $__env->startSection('title', 'Manage Appointments'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-4">
    <h2 class="mb-4">
        <i class="fas fa-calendar-alt me-2"></i>
        Manage Appointments
    </h2>

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h3 class="text-primary mb-0" id="totalCount">0</h3>
                    <small class="text-muted">Total</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h3 class="text-success mb-0" id="confirmedCount">0</h3>
                    <small class="text-muted">Confirmed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h3 class="text-warning mb-0" id="completedCount">0</h3>
                    <small class="text-muted">Completed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h3 class="text-danger mb-0" id="cancelledCount">0</h3>
                    <small class="text-muted">Cancelled</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Provider</label>
                    <select class="form-select" id="filter_provider" onchange="loadAppointments()">
                        <option value="">All Providers</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="filter_status" onchange="loadAppointments()">
                        <option value="">All Statuses</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date From</label>
                    <input type="date" class="form-control" id="filter_date_from" onchange="loadAppointments()">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date To</label>
                    <input type="date" class="form-control" id="filter_date_to" onchange="loadAppointments()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-secondary w-100" onclick="clearFilters()">
                        <i class="fas fa-redo me-2"></i>Clear Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">All Appointments</h5>
        </div>
        <div class="card-body">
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentsTableBody">
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="spinner-border text-primary" role="status"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Appointment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
let detailsModal;

document.addEventListener('DOMContentLoaded', () => {
    detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
    loadProviders();
    loadAppointments();
});

async function loadProviders() {
    try {
        const response = await fetch('/api/providers?status=active');
        const data = await response.json();
        
        const select = document.getElementById('filter_provider');
        select.innerHTML = '<option value="">All Providers</option>';
        
        data.data.forEach(provider => {
            const option = document.createElement('option');
            option.value = provider.id;
            option.textContent = provider.name;
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Failed to load providers');
    }
}

async function loadAppointments() {
    const providerId = document.getElementById('filter_provider').value;
    const status = document.getElementById('filter_status').value;
    const dateFrom = document.getElementById('filter_date_from').value;
    const dateTo = document.getElementById('filter_date_to').value;
    
    let url = '/api/appointments?';
    if (providerId) url += `provider_id=${providerId}&`;
    if (status) url += `status=${status}&`;
    if (dateFrom) url += `date_from=${dateFrom}&`;
    if (dateTo) url += `date_to=${dateTo}&`;
    
    try {
        const response = await fetch(url);
        const data = await response.json();
        
        updateStatistics(data.data);
        
        const tbody = document.getElementById('appointmentsTableBody');
        tbody.innerHTML = '';
        
        if (data.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">No appointments found</td></tr>';
            return;
        }
        
        data.data.forEach(appointment => {
            const row = document.createElement('tr');
            
            let statusBadge;
            if (appointment.status === 'confirmed') {
                statusBadge = '<span class="badge bg-primary">Confirmed</span>';
            } else if (appointment.status === 'cancelled') {
                statusBadge = '<span class="badge bg-danger">Cancelled</span>';
            } else {
                statusBadge = '<span class="badge bg-success">Completed</span>';
            }
            
            row.innerHTML = `
                <td>#${appointment.id}</td>
                <td>${appointment.user.name}</td>
                <td>${appointment.provider.name}</td>
                <td>${appointment.service.name}</td>
                <td>${new Date(appointment.appointment_date).toLocaleDateString()}</td>
                <td>${formatTime(appointment.start_time)}</td>
                <td>${statusBadge}</td>
                <td>
                    <button class="btn btn-sm btn-info" onclick='viewDetails(${JSON.stringify(appointment).replace(/'/g, "&#39;")})'>
                        <i class="fas fa-eye"></i>
                    </button>
                    ${appointment.status === 'confirmed' ? `
                        <select class="btn btn-sm btn-warning" onchange="updateStatus(${appointment.id}, this.value)">
                            <option value="">Change Status</option>
                            <option value="completed">Mark Completed</option>
                            <option value="cancelled">Mark Cancelled</option>
                        </select>
                    ` : ''}
                    <button class="btn btn-sm btn-danger" onclick="deleteAppointment(${appointment.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });
    } catch (error) {
        showAlert('Failed to load appointments', 'danger');
    }
}

function updateStatistics(appointments) {
    const total = appointments.length;
    const confirmed = appointments.filter(a => a.status === 'confirmed').length;
    const completed = appointments.filter(a => a.status === 'completed').length;
    const cancelled = appointments.filter(a => a.status === 'cancelled').length;
    
    document.getElementById('totalCount').textContent = total;
    document.getElementById('confirmedCount').textContent = confirmed;
    document.getElementById('completedCount').textContent = completed;
    document.getElementById('cancelledCount').textContent = cancelled;
}

function formatTime(time24) {
    const [hours, minutes] = time24.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour % 12 || 12;
    return `${hour12}:${minutes} ${ampm}`;
}

function viewDetails(appointment) {
    const content = `
        <dl class="row">
            <dt class="col-sm-4">Appointment ID:</dt>
            <dd class="col-sm-8">#${appointment.id}</dd>
            
            <dt class="col-sm-4">Patient:</dt>
            <dd class="col-sm-8">${appointment.user.name}<br><small class="text-muted">${appointment.user.email}</small></dd>
            
            <dt class="col-sm-4">Provider:</dt>
            <dd class="col-sm-8">${appointment.provider.name}<br><small class="text-muted">${appointment.provider.specialty}</small></dd>
            
            <dt class="col-sm-4">Service:</dt>
            <dd class="col-sm-8">${appointment.service.name}<br><small class="text-muted">$${parseFloat(appointment.service.price).toFixed(2)} - ${appointment.service.duration} min</small></dd>
            
            <dt class="col-sm-4">Date & Time:</dt>
            <dd class="col-sm-8">${new Date(appointment.appointment_date).toLocaleDateString()}<br>${formatTime(appointment.start_time)} - ${formatTime(appointment.end_time)}</dd>
            
            <dt class="col-sm-4">Status:</dt>
            <dd class="col-sm-8">
                ${appointment.status === 'confirmed' ? '<span class="badge bg-primary">Confirmed</span>' :
                  appointment.status === 'cancelled' ? '<span class="badge bg-danger">Cancelled</span>' :
                  '<span class="badge bg-success">Completed</span>'}
            </dd>
            
            <dt class="col-sm-4">Notes:</dt>
            <dd class="col-sm-8">${appointment.notes || '<em class="text-muted">No notes</em>'}</dd>
            
            <dt class="col-sm-4">Created At:</dt>
            <dd class="col-sm-8">${new Date(appointment.created_at).toLocaleString()}</dd>
        </dl>
    `;
    
    document.getElementById('detailsContent').innerHTML = content;
    detailsModal.show();
}

async function updateStatus(id, newStatus) {
    if (!newStatus) return;
    
    if (!confirm(`Are you sure you want to mark this appointment as ${newStatus}?`)) {
        event.target.value = '';
        return;
    }
    
    try {
        const response = await fetch(`/api/appointments/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: newStatus })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Appointment status updated successfully', 'success');
            loadAppointments();
        } else {
            showAlert(data.error || 'Failed to update status', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}

async function deleteAppointment(id) {
    if (!confirm('Are you sure you want to delete this appointment?')) {
        return;
    }
    
    try {
        const response = await fetch(`/api/appointments/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Appointment deleted successfully', 'success');
            loadAppointments();
        } else {
            showAlert(data.error || 'Failed to delete appointment', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}

function clearFilters() {
    document.getElementById('filter_provider').value = '';
    document.getElementById('filter_status').value = '';
    document.getElementById('filter_date_from').value = '';
    document.getElementById('filter_date_to').value = '';
    loadAppointments();
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\projects\hungrybphp\laraproj\resources\views/admin/appointments/index.blade.php ENDPATH**/ ?>
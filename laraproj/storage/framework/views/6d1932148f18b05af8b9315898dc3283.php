

<?php $__env->startSection('title', 'Manage Time Slots'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-clock me-2"></i>
            Manage Time Slots
        </h2>
        <div>
            <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#bulkCreateModal">
                <i class="fas fa-plus-circle me-2"></i>Bulk Create
            </button>
            <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addTimeslotForm">
                <i class="fas fa-plus me-2"></i>Add Single Slot
            </button>
        </div>
    </div>

    <!-- Add Single Timeslot Form -->
    <div class="collapse mb-4" id="addTimeslotForm">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add Single Time Slot</h5>
            </div>
            <div class="card-body">
                <form id="timeslotForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="provider_id" class="form-label">Provider *</label>
                            <select class="form-select" id="provider_id" required></select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="date" class="form-label">Date *</label>
                            <input type="date" class="form-control" id="date" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="start_time" class="form-label">Start Time *</label>
                            <input type="time" class="form-control" id="start_time" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="end_time" class="form-label">End Time *</label>
                            <input type="time" class="form-control" id="end_time" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Create Time Slot
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Filter by Provider</label>
                    <select class="form-select" id="filter_provider" onchange="loadTimeSlots()">
                        <option value="">All Providers</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Filter by Date</label>
                    <input type="date" class="form-control" id="filter_date" onchange="loadTimeSlots()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Filter by Status</label>
                    <select class="form-select" id="filter_status" onchange="loadTimeSlots()">
                        <option value="">All Statuses</option>
                        <option value="available">Available</option>
                        <option value="booked">Booked</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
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

    <!-- Time Slots List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Time Slots (Max 1000 displayed)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Provider</th>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="timeslotsTableBody">
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="spinner-border text-primary" role="status"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Create Modal -->
<div class="modal fade" id="bulkCreateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Create Time Slots</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="bulkCreateForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="bulk_provider_id" class="form-label">Provider *</label>
                            <select class="form-select" id="bulk_provider_id" required></select>
                        </div>
                        <div class="col-md-6">
                            <label for="bulk_date" class="form-label">Date *</label>
                            <input type="date" class="form-control" id="bulk_date" required>
                        </div>
                    </div>
                    <label class="form-label">Select Time Slots:</label>
                    <div class="row g-2" id="bulkSlotsCheckboxes">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="09:00-10:00" id="slot1">
                                <label class="form-check-label" for="slot1">9:00 AM - 10:00 AM</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="10:00-11:00" id="slot2">
                                <label class="form-check-label" for="slot2">10:00 AM - 11:00 AM</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="11:00-12:00" id="slot3">
                                <label class="form-check-label" for="slot3">11:00 AM - 12:00 PM</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="12:00-13:00" id="slot4">
                                <label class="form-check-label" for="slot4">12:00 PM - 1:00 PM</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="13:00-14:00" id="slot5">
                                <label class="form-check-label" for="slot5">1:00 PM - 2:00 PM</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="14:00-15:00" id="slot6">
                                <label class="form-check-label" for="slot6">2:00 PM - 3:00 PM</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="15:00-16:00" id="slot7">
                                <label class="form-check-label" for="slot7">3:00 PM - 4:00 PM</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="16:00-17:00" id="slot8">
                                <label class="form-check-label" for="slot8">4:00 PM - 5:00 PM</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="bulkCreateSlots()">Create Selected Slots</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
let bulkModal;

document.addEventListener('DOMContentLoaded', () => {
    bulkModal = new bootstrap.Modal(document.getElementById('bulkCreateModal'));
    
    // Set min date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').min = today;
    document.getElementById('bulk_date').min = today;
    
    loadProviders();
    loadTimeSlots();
});

async function loadProviders() {
    try {
        const response = await fetch('/api/providers?status=active');
        const data = await response.json();
        
        const selects = ['provider_id', 'filter_provider', 'bulk_provider_id'];
        selects.forEach(selectId => {
            const select = document.getElementById(selectId);
            select.innerHTML = selectId === 'filter_provider' ? '<option value="">All Providers</option>' : '<option value="">Select Provider</option>';
            
            data.data.forEach(provider => {
                const option = document.createElement('option');
                option.value = provider.id;
                option.textContent = `${provider.name} - ${provider.specialty}`;
                select.appendChild(option);
            });
        });
    } catch (error) {
        showAlert('Failed to load providers', 'danger');
    }
}

async function loadTimeSlots() {
    const providerId = document.getElementById('filter_provider').value;
    const date = document.getElementById('filter_date').value;
    const status = document.getElementById('filter_status').value;
    
    let url = '/api/timeslots?';
    if (providerId) url += `provider_id=${providerId}&`;
    if (date) url += `date=${date}&`;
    if (status) url += `status=${status}&`;
    
    try {
        const response = await fetch(url);
        const data = await response.json();
        
        const tbody = document.getElementById('timeslotsTableBody');
        tbody.innerHTML = '';
        
        if (data.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">No time slots found</td></tr>';
            return;
        }
        
        data.data.forEach(slot => {
            const row = document.createElement('tr');
            
            let statusBadge, statusClass;
            if (slot.status === 'available') {
                statusBadge = '<span class="badge bg-success">Available</span>';
                statusClass = 'table-success';
            } else if (slot.status === 'booked') {
                statusBadge = '<span class="badge bg-danger">Booked</span>';
                statusClass = 'table-danger';
            } else {
                statusBadge = '<span class="badge bg-secondary">Unavailable</span>';
                statusClass = 'table-secondary';
            }
            
            row.className = statusClass;
            row.innerHTML = `
                <td>${slot.id}</td>
                <td>${slot.provider.name}</td>
                <td>${new Date(slot.date).toLocaleDateString()}</td>
                <td>${formatTime(slot.start_time)}</td>
                <td>${formatTime(slot.end_time)}</td>
                <td>${statusBadge}</td>
                <td>
                    ${slot.status !== 'booked' ? `
                        <button class="btn btn-sm ${slot.status === 'available' ? 'btn-warning' : 'btn-success'}" 
                                onclick="toggleStatus(${slot.id}, '${slot.status}')">
                            <i class="fas fa-toggle-${slot.status === 'available' ? 'off' : 'on'}"></i>
                        </button>
                    ` : ''}
                    ${slot.status !== 'booked' ? `
                        <button class="btn btn-sm btn-danger" onclick="deleteSlot(${slot.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    ` : '<span class="text-muted">Locked</span>'}
                </td>
            `;
            tbody.appendChild(row);
        });
    } catch (error) {
        showAlert('Failed to load time slots', 'danger');
    }
}

function formatTime(time24) {
    const [hours, minutes] = time24.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour % 12 || 12;
    return `${hour12}:${minutes} ${ampm}`;
}

document.getElementById('timeslotForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        provider_id: document.getElementById('provider_id').value,
        date: document.getElementById('date').value,
        start_time: document.getElementById('start_time').value,
        end_time: document.getElementById('end_time').value,
    };
    
    try {
        const response = await fetch('/api/timeslots', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Time slot created successfully', 'success');
            resetForm();
            loadTimeSlots();
        } else {
            showAlert(data.error || 'Failed to create time slot', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
});

async function bulkCreateSlots() {
    const providerId = document.getElementById('bulk_provider_id').value;
    const date = document.getElementById('bulk_date').value;
    
    if (!providerId || !date) {
        showAlert('Please select provider and date', 'warning');
        return;
    }
    
    const checkboxes = document.querySelectorAll('#bulkSlotsCheckboxes input[type="checkbox"]:checked');
    if (checkboxes.length === 0) {
        showAlert('Please select at least one time slot', 'warning');
        return;
    }
    
    const slots = Array.from(checkboxes).map(cb => {
        const [start, end] = cb.value.split('-');
        return {
            start_time: start,
            end_time: end
        };
    });
    
    try {
        const response = await fetch('/api/timeslots/bulk', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                provider_id: providerId,
                date: date,
                slots: slots
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            let message = `Created ${data.created} slot(s)`;
            if (data.failed > 0) {
                message += `, ${data.failed} failed`;
            }
            showAlert(message, data.failed > 0 ? 'warning' : 'success');
            
            if (data.errors && data.errors.length > 0) {
                console.log('Errors:', data.errors);
            }
            
            bulkModal.hide();
            document.getElementById('bulkCreateForm').reset();
            loadTimeSlots();
        } else {
            showAlert(data.error || 'Failed to create slots', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}

async function toggleStatus(id, currentStatus) {
    const newStatus = currentStatus === 'available' ? 'unavailable' : 'available';
    
    try {
        const response = await fetch(`/api/timeslots/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: newStatus })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Status updated successfully', 'success');
            loadTimeSlots();
        } else {
            showAlert(data.error || 'Failed to update status', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}

async function deleteSlot(id) {
    if (!confirm('Are you sure you want to delete this time slot?')) {
        return;
    }
    
    try {
        const response = await fetch(`/api/timeslots/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Time slot deleted successfully', 'success');
            loadTimeSlots();
        } else {
            showAlert(data.error || 'Failed to delete time slot', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}

function clearFilters() {
    document.getElementById('filter_provider').value = '';
    document.getElementById('filter_date').value = '';
    document.getElementById('filter_status').value = '';
    loadTimeSlots();
}

function resetForm() {
    document.getElementById('timeslotForm').reset();
    const collapse = bootstrap.Collapse.getInstance(document.getElementById('addTimeslotForm'));
    if (collapse) collapse.hide();
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\projects\hungrybphp\laraproj\resources\views/admin/timeslots/index.blade.php ENDPATH**/ ?>
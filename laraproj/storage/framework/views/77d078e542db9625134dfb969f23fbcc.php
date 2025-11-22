

<?php $__env->startSection('title', 'Manage Services'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-concierge-bell me-2"></i>
            Manage Services
        </h2>
        <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addServiceForm">
            <i class="fas fa-plus me-2"></i>Add New Service
        </button>
    </div>

    <!-- Add Service Form -->
    <div class="collapse mb-4" id="addServiceForm">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add New Service</h5>
            </div>
            <div class="card-body">
                <form id="serviceForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Service Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="duration" class="form-label">Duration (minutes) *</label>
                            <input type="number" class="form-control" id="duration" name="duration" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price ($) *</label>
                            <input type="number" class="form-control" id="price" name="price" min="0.01" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Save Service
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Services List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">All Services</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Providers</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="servicesTableBody">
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

<!-- Edit Service Modal -->
<div class="modal fade" id="editServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editServiceForm">
                    <input type="hidden" id="edit_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Service Name *</label>
                        <input type="text" class="form-control" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_duration" class="form-label">Duration (minutes) *</label>
                        <input type="number" class="form-control" id="edit_duration" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_price" class="form-label">Price ($) *</label>
                        <input type="number" class="form-control" id="edit_price" min="0.01" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status *</label>
                        <select class="form-select" id="edit_status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="updateService()">Save Changes</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
let editModal;

document.addEventListener('DOMContentLoaded', () => {
    editModal = new bootstrap.Modal(document.getElementById('editServiceModal'));
    loadServices();
});

async function loadServices() {
    try {
        const response = await fetch('/api/services');
        const data = await response.json();
        
        const tbody = document.getElementById('servicesTableBody');
        tbody.innerHTML = '';
        
        if (data.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">No services found</td></tr>';
            return;
        }
        
        data.data.forEach(service => {
            const row = document.createElement('tr');
            const statusBadge = service.status === 'active' 
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-secondary">Inactive</span>';
            
            row.innerHTML = `
                <td>${service.id}</td>
                <td>${service.name}</td>
                <td>${service.description || '-'}</td>
                <td>${service.duration} min</td>
                <td>$${parseFloat(service.price).toFixed(2)}</td>
                <td>${statusBadge}</td>
                <td><span class="badge bg-info">${service.providers_count || 0} Provider(s)</span></td>
                <td>
                    <button class="btn btn-sm btn-warning" onclick='editService(${JSON.stringify(service).replace(/'/g, "&#39;")})'>
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteService(${service.id}, '${service.name}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });
    } catch (error) {
        showAlert('Failed to load services', 'danger');
    }
}

document.getElementById('serviceForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('name').value,
        description: document.getElementById('description').value,
        duration: parseInt(document.getElementById('duration').value),
        price: parseFloat(document.getElementById('price').value),
        status: document.getElementById('status').value,
    };
    
    try {
        const response = await fetch('/api/services', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Service created successfully', 'success');
            resetForm();
            loadServices();
        } else {
            showAlert(data.error || 'Failed to create service', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
});

function resetForm() {
    document.getElementById('serviceForm').reset();
    const collapse = bootstrap.Collapse.getInstance(document.getElementById('addServiceForm'));
    if (collapse) collapse.hide();
}

function editService(service) {
    document.getElementById('edit_id').value = service.id;
    document.getElementById('edit_name').value = service.name;
    document.getElementById('edit_description').value = service.description || '';
    document.getElementById('edit_duration').value = service.duration;
    document.getElementById('edit_price').value = service.price;
    document.getElementById('edit_status').value = service.status;
    
    editModal.show();
}

async function updateService() {
    const id = document.getElementById('edit_id').value;
    const formData = {
        name: document.getElementById('edit_name').value,
        description: document.getElementById('edit_description').value,
        duration: parseInt(document.getElementById('edit_duration').value),
        price: parseFloat(document.getElementById('edit_price').value),
        status: document.getElementById('edit_status').value,
    };
    
    try {
        const response = await fetch(`/api/services/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Service updated successfully', 'success');
            editModal.hide();
            loadServices();
        } else {
            showAlert(data.error || 'Failed to update service', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}

async function deleteService(id, name) {
    if (!confirm(`Are you sure you want to delete service "${name}"?`)) {
        return;
    }
    
    try {
        const response = await fetch(`/api/services/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Service deleted successfully', 'success');
            loadServices();
        } else {
            showAlert(data.error || 'Failed to delete service', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\projects\hungrybphp\laraproj\resources\views/admin/services/index.blade.php ENDPATH**/ ?>
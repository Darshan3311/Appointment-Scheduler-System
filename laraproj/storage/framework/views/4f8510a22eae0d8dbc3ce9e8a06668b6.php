

<?php $__env->startSection('title', 'Manage Providers'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-user-md me-2"></i>
            Manage Providers
        </h2>
        <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addProviderForm">
            <i class="fas fa-plus me-2"></i>Add New Provider
        </button>
    </div>

    <!-- Add Provider Form (Collapsible) -->
    <div class="collapse mb-4" id="addProviderForm">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add New Provider</h5>
            </div>
            <div class="card-body">
                <form id="providerForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="specialty" class="form-label">Specialty *</label>
                            <input type="text" class="form-control" id="specialty" name="specialty" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Save Provider
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Providers List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">All Providers</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Specialty</th>
                            <th>Status</th>
                            <th>Services</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="providersTableBody">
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

<!-- Edit Provider Modal -->
<div class="modal fade" id="editProviderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Provider</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editProviderForm">
                    <input type="hidden" id="edit_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="edit_email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_phone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="edit_phone">
                    </div>
                    <div class="mb-3">
                        <label for="edit_specialty" class="form-label">Specialty *</label>
                        <input type="text" class="form-control" id="edit_specialty" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status *</label>
                        <select class="form-select" id="edit_status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="updateProvider()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Link Services Modal -->
<div class="modal fade" id="linkServicesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Link Services</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="link_provider_id">
                <p class="mb-3">Select services to link with <strong id="link_provider_name"></strong>:</p>
                <div id="servicesCheckboxes"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveServiceLinks()">Save Changes</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
let allServices = [];
let editModal, linkServicesModal;

document.addEventListener('DOMContentLoaded', () => {
    editModal = new bootstrap.Modal(document.getElementById('editProviderModal'));
    linkServicesModal = new bootstrap.Modal(document.getElementById('linkServicesModal'));
    
    loadProviders();
    loadAllServices();
});

async function loadProviders() {
    try {
        const response = await fetch('/api/providers');
        const data = await response.json();
        
        const tbody = document.getElementById('providersTableBody');
        tbody.innerHTML = '';
        
        if (data.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">No providers found</td></tr>';
            return;
        }
        
        data.data.forEach(provider => {
            const row = document.createElement('tr');
            const statusBadge = provider.status === 'active' 
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-secondary">Inactive</span>';
            
            const servicesCount = provider.services ? provider.services.length : 0;
            
            row.innerHTML = `
                <td>${provider.id}</td>
                <td>${provider.name}</td>
                <td>${provider.email}</td>
                <td>${provider.phone || '-'}</td>
                <td>${provider.specialty}</td>
                <td>${statusBadge}</td>
                <td>
                    <button class="btn btn-sm btn-info" onclick="openLinkServices(${provider.id}, '${provider.name}', ${JSON.stringify(provider.services || []).replace(/"/g, '&quot;')})">
                        <i class="fas fa-link me-1"></i>${servicesCount} Service(s)
                    </button>
                </td>
                <td>
                    <button class="btn btn-sm btn-warning" onclick="editProvider(${provider.id}, '${provider.name}', '${provider.email}', '${provider.phone || ''}', '${provider.specialty}', '${provider.status}')">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteProvider(${provider.id}, '${provider.name}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });
    } catch (error) {
        showAlert('Failed to load providers', 'danger');
    }
}

async function loadAllServices() {
    try {
        const response = await fetch('/api/services?status=active');
        const data = await response.json();
        allServices = data.data;
    } catch (error) {
        console.error('Failed to load services');
    }
}

document.getElementById('providerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        specialty: document.getElementById('specialty').value,
        status: document.getElementById('status').value,
    };
    
    try {
        const response = await fetch('/api/providers', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Provider created successfully', 'success');
            resetForm();
            loadProviders();
        } else {
            showAlert(data.error || 'Failed to create provider', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
});

function resetForm() {
    document.getElementById('providerForm').reset();
    const collapse = bootstrap.Collapse.getInstance(document.getElementById('addProviderForm'));
    if (collapse) collapse.hide();
}

function editProvider(id, name, email, phone, specialty, status) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('edit_specialty').value = specialty;
    document.getElementById('edit_status').value = status;
    
    editModal.show();
}

async function updateProvider() {
    const id = document.getElementById('edit_id').value;
    const formData = {
        name: document.getElementById('edit_name').value,
        email: document.getElementById('edit_email').value,
        phone: document.getElementById('edit_phone').value,
        specialty: document.getElementById('edit_specialty').value,
        status: document.getElementById('edit_status').value,
    };
    
    try {
        const response = await fetch(`/api/providers/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Provider updated successfully', 'success');
            editModal.hide();
            loadProviders();
        } else {
            showAlert(data.error || 'Failed to update provider', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}

async function deleteProvider(id, name) {
    if (!confirm(`Are you sure you want to delete provider "${name}"?`)) {
        return;
    }
    
    try {
        const response = await fetch(`/api/providers/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Provider deleted successfully', 'success');
            loadProviders();
        } else {
            showAlert(data.error || 'Failed to delete provider', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}

function openLinkServices(providerId, providerName, linkedServices) {
    document.getElementById('link_provider_id').value = providerId;
    document.getElementById('link_provider_name').textContent = providerName;
    
    const linkedServiceIds = linkedServices.map(s => s.id);
    
    const container = document.getElementById('servicesCheckboxes');
    container.innerHTML = '';
    
    allServices.forEach(service => {
        const isChecked = linkedServiceIds.includes(service.id) ? 'checked' : '';
        const div = document.createElement('div');
        div.className = 'form-check mb-2';
        div.innerHTML = `
            <input class="form-check-input" type="checkbox" value="${service.id}" id="service_${service.id}" ${isChecked}>
            <label class="form-check-label" for="service_${service.id}">
                ${service.name} <small class="text-muted">($${parseFloat(service.price).toFixed(2)} - ${service.duration} min)</small>
            </label>
        `;
        container.appendChild(div);
    });
    
    linkServicesModal.show();
}

async function saveServiceLinks() {
    const providerId = document.getElementById('link_provider_id').value;
    const checkboxes = document.querySelectorAll('#servicesCheckboxes input[type="checkbox"]:checked');
    const serviceIds = Array.from(checkboxes).map(cb => parseInt(cb.value));
    
    try {
        const response = await fetch(`/api/providers/${providerId}/services/sync`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ service_ids: serviceIds })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Services linked successfully', 'success');
            linkServicesModal.hide();
            loadProviders();
        } else {
            showAlert(data.error || 'Failed to link services', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred', 'danger');
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\projects\hungrybphp\laraproj\resources\views/admin/providers/index.blade.php ENDPATH**/ ?>
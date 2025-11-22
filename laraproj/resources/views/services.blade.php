@extends('layouts.app')

@section('title', 'Available Services - Appointment Booking')

@section('content')
<!-- Page Header -->
<div class="bg-primary text-white py-4">
    <div class="container">
        <h1 class="h3 mb-0">
            <i class="fas fa-stethoscope me-2"></i>
            Our Services
        </h1>
    </div>
</div>

<!-- Services Grid -->
<div class="container py-5">
    <div class="row g-4" id="servicesGrid">
        <!-- Services will be loaded here -->
        <div class="col-12 text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading services...</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Load all active services
document.addEventListener('DOMContentLoaded', async () => {
    await loadServices();
});

async function loadServices() {
    const grid = document.getElementById('servicesGrid');
    
    try {
        const response = await fetch('/api/services?status=active');
        const data = await response.json();
        
        grid.innerHTML = '';
        
        if (!data.success || data.data.length === 0) {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        No services available at the moment.
                    </div>
                </div>
            `;
            return;
        }
        
        data.data.forEach(service => {
            const col = document.createElement('div');
            col.className = 'col-md-6 col-lg-4';
            col.innerHTML = `
                <div class="card h-100 shadow-sm border-0 service-card">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center" 
                                 style="width: 60px; height: 60px;">
                                <i class="fas fa-heartbeat fa-2x text-primary"></i>
                            </div>
                        </div>
                        <h5 class="card-title">${service.name}</h5>
                        <p class="card-text text-muted flex-grow-1">${service.description || 'Professional healthcare service'}</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                ${service.duration} minutes
                            </span>
                            <span class="h5 mb-0 text-primary">
                                $${parseFloat(service.price).toFixed(2)}
                            </span>
                        </div>
                        <a href="${session_user_id ? '/book-appointment?service=' + service.id : '/login'}" 
                           class="btn btn-primary w-100">
                            <i class="fas fa-calendar-plus me-2"></i>
                            Book Now
                        </a>
                    </div>
                </div>
            `;
            grid.appendChild(col);
        });
        
    } catch (error) {
        grid.innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Failed to load services. Please try again later.
                </div>
            </div>
        `;
    }
}

// Store session user ID for JavaScript access
const session_user_id = {{ session('user_id') ?? 'null' }};
</script>

<style>
.service-card {
    transition: all 0.3s ease;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
}
</style>
@endsection

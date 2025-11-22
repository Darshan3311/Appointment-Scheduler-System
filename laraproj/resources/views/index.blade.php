@extends('layouts.app')

@section('title', 'Welcome - Appointment Booking System')

@section('content')
<!-- Hero Section -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Book Your Appointment Today</h1>
                <p class="lead mb-4">Fast, easy, and convenient appointment booking with top healthcare professionals.</p>
                <div>
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-user-plus me-2"></i>Get Started
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <i class="fas fa-calendar-check" style="font-size: 12rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose Us?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-primary mb-3">
                            <i class="fas fa-clock fa-3x"></i>
                        </div>
                        <h5 class="card-title">24/7 Booking</h5>
                        <p class="card-text">Book appointments anytime, anywhere at your convenience.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-primary mb-3">
                            <i class="fas fa-user-md fa-3x"></i>
                        </div>
                        <h5 class="card-title">Expert Providers</h5>
                        <p class="card-text">Choose from qualified and experienced healthcare professionals.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-primary mb-3">
                            <i class="fas fa-mobile-alt fa-3x"></i>
                        </div>
                        <h5 class="card-title">Easy Management</h5>
                        <p class="card-text">Manage your appointments easily from your dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">How It Works</h2>
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 80px; height: 80px;">
                    <span class="fs-2 fw-bold">1</span>
                </div>
                <h5>Create Account</h5>
                <p class="text-muted">Sign up with your email in seconds</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 80px; height: 80px;">
                    <span class="fs-2 fw-bold">2</span>
                </div>
                <h5>Choose Provider</h5>
                <p class="text-muted">Select from our list of professionals</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 80px; height: 80px;">
                    <span class="fs-2 fw-bold">3</span>
                </div>
                <h5>Pick Date & Time</h5>
                <p class="text-muted">Choose your preferred slot</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 80px; height: 80px;">
                    <span class="fs-2 fw-bold">4</span>
                </div>
                <h5>Confirm Booking</h5>
                <p class="text-muted">Get instant confirmation</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Showcase Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Our Services</h2>
            <p class="lead text-muted">Explore our comprehensive range of healthcare services</p>
        </div>
        <div class="row g-4" id="servicesShowcase">
            <div class="col-12 text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="/services" class="btn btn-outline-primary btn-lg">
                View All Services <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- How It Works Section -->

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Ready to Get Started?</h2>
        <p class="lead mb-4">Join thousands of satisfied users who trust our platform for their healthcare needs.</p>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg">
            <i class="fas fa-calendar-plus me-2"></i>Book Your First Appointment
        </a>
    </div>
</section>
@endsection

@section('scripts')
<script>
// Load featured services on homepage
document.addEventListener('DOMContentLoaded', async () => {
    await loadFeaturedServices();
});

async function loadFeaturedServices() {
    const container = document.getElementById('servicesShowcase');
    
    try {
        const response = await fetch('/api/services?status=active');
        const data = await response.json();
        
        container.innerHTML = '';
        
        if (data.success && data.data.length > 0) {
            // Show first 3 services
            data.data.slice(0, 3).forEach(service => {
                const col = document.createElement('div');
                col.className = 'col-md-4';
                col.innerHTML = `
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 70px; height: 70px;">
                                <i class="fas fa-heartbeat fa-2x text-primary"></i>
                            </div>
                            <h5 class="card-title">${service.name}</h5>
                            <p class="card-text text-muted">${service.description || 'Professional healthcare service'}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="text-muted small">
                                    <i class="fas fa-clock me-1"></i>${service.duration} min
                                </span>
                                <span class="h5 mb-0 text-primary">$${parseFloat(service.price).toFixed(2)}</span>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(col);
            });
        } else {
            container.innerHTML = '<div class="col-12"><p class="text-center text-muted">No services available</p></div>';
        }
    } catch (error) {
        container.innerHTML = '<div class="col-12"><p class="text-center text-danger">Failed to load services</p></div>';
    }
}
</script>
@endsection

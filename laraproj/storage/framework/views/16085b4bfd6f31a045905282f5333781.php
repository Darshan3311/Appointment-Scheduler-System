

<?php $__env->startSection('title', 'Book Appointment - Appointment Booking'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="mb-4">
        <i class="fas fa-calendar-plus text-primary me-2"></i>
        Book New Appointment
    </h2>

    <!-- Progress Steps -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between">
                <div class="text-center flex-fill" id="step1-indicator">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2" 
                         style="width: 40px; height: 40px;">1</div>
                    <p class="small mb-0">Provider</p>
                </div>
                <div class="text-center flex-fill" id="step2-indicator">
                    <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center mb-2" 
                         style="width: 40px; height: 40px;">2</div>
                    <p class="small mb-0">Service</p>
                </div>
                <div class="text-center flex-fill" id="step3-indicator">
                    <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center mb-2" 
                         style="width: 40px; height: 40px;">3</div>
                    <p class="small mb-0">Date & Time</p>
                </div>
                <div class="text-center flex-fill" id="step4-indicator">
                    <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center mb-2" 
                         style="width: 40px; height: 40px;">4</div>
                    <p class="small mb-0">Confirm</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <!-- Step 1: Select Provider -->
            <div id="step1" class="booking-step">
                <h4 class="mb-3">Step 1: Select Provider</h4>
                <div class="row">
                    <div class="col-md-6">
                        <label for="provider" class="form-label">Choose a Provider</label>
                        <select id="provider" class="form-select form-select-lg" required>
                            <option value="">-- Select Provider --</option>
                        </select>
                        <div id="providerInfo" class="mt-3"></div>
                    </div>
                </div>
                <button class="btn btn-primary mt-3" onclick="nextStep(2)" id="step1Next" disabled>
                    Next <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>

            <!-- Step 2: Select Service -->
            <div id="step2" class="booking-step" style="display: none;">
                <h4 class="mb-3">Step 2: Select Service</h4>
                <div id="servicesList" class="row g-3"></div>
                <div class="mt-3">
                    <button class="btn btn-secondary" onclick="prevStep(1)">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </button>
                    <button class="btn btn-primary ms-2" onclick="nextStep(3)" id="step2Next" disabled>
                        Next <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: Select Date & Time -->
            <div id="step3" class="booking-step" style="display: none;">
                <h4 class="mb-3">Step 3: Select Date & Time</h4>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="appointmentDate" class="form-label">Select Date</label>
                        <input type="date" id="appointmentDate" class="form-control" required>
                    </div>
                </div>
                <div id="timeSlotsContainer"></div>
                <div class="mt-3">
                    <button class="btn btn-secondary" onclick="prevStep(2)">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </button>
                    <button class="btn btn-primary ms-2" onclick="nextStep(4)" id="step3Next" disabled>
                        Next <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Step 4: Confirmation -->
            <div id="step4" class="booking-step" style="display: none;">
                <h4 class="mb-3">Step 4: Confirm Booking</h4>
                <div class="card bg-light">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Appointment Summary</h5>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Provider:</dt>
                            <dd class="col-sm-8" id="summaryProvider">-</dd>
                            
                            <dt class="col-sm-4">Service:</dt>
                            <dd class="col-sm-8" id="summaryService">-</dd>
                            
                            <dt class="col-sm-4">Date:</dt>
                            <dd class="col-sm-8" id="summaryDate">-</dd>
                            
                            <dt class="col-sm-4">Time:</dt>
                            <dd class="col-sm-8" id="summaryTime">-</dd>
                            
                            <dt class="col-sm-4">Duration:</dt>
                            <dd class="col-sm-8" id="summaryDuration">-</dd>
                            
                            <dt class="col-sm-4">Price:</dt>
                            <dd class="col-sm-8" id="summaryPrice">-</dd>
                        </dl>
                    </div>
                </div>
                <div class="mt-3">
                    <label for="notes" class="form-label">Additional Notes (Optional)</label>
                    <textarea id="notes" class="form-control" rows="3" placeholder="Any special requests or information..."></textarea>
                </div>
                <div class="mt-3">
                    <button class="btn btn-secondary" onclick="prevStep(3)">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </button>
                    <button class="btn btn-success ms-2" onclick="confirmBooking()">
                        <i class="fas fa-check me-2"></i>Confirm Booking
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
let bookingData = {
    providerId: null,
    providerName: '',
    serviceId: null,
    serviceName: '',
    serviceDuration: 0,
    servicePrice: 0,
    timeslotId: null,
    date: '',
    startTime: '',
    endTime: ''
};

// Load providers on page load
document.addEventListener('DOMContentLoaded', async () => {
    await loadProviders();
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('appointmentDate').min = today;
    document.getElementById('appointmentDate').value = today;
});

async function loadProviders() {
    try {
        const response = await fetch('/api/providers?status=active');
        const data = await response.json();
        
        const select = document.getElementById('provider');
        data.data.forEach(provider => {
            const option = document.createElement('option');
            option.value = provider.id;
            option.textContent = `${provider.name} - ${provider.specialty}`;
            option.dataset.name = provider.name;
            option.dataset.specialty = provider.specialty;
            select.appendChild(option);
        });
    } catch (error) {
        showAlert('Failed to load providers', 'danger');
    }
}

document.getElementById('provider').addEventListener('change', async (e) => {
    const selectedOption = e.target.options[e.target.selectedIndex];
    
    if (e.target.value) {
        bookingData.providerId = e.target.value;
        bookingData.providerName = selectedOption.dataset.name;
        
        document.getElementById('providerInfo').innerHTML = `
            <div class="alert alert-info">
                <strong>${selectedOption.dataset.name}</strong><br>
                Specialty: ${selectedOption.dataset.specialty}
            </div>
        `;
        
        document.getElementById('step1Next').disabled = false;
    } else {
        document.getElementById('step1Next').disabled = true;
        document.getElementById('providerInfo').innerHTML = '';
    }
});

async function loadServices() {
    try {
        console.log('Loading services for provider:', bookingData.providerId);
        const response = await fetch(`/api/providers/${bookingData.providerId}/services`);
        console.log('Response status:', response.status);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Services data:', data);
        
        const container = document.getElementById('servicesList');
        container.innerHTML = '';
        
        if (!data.success) {
            container.innerHTML = `<div class="col-12"><div class="alert alert-danger">${data.error || 'Failed to load services'}</div></div>`;
            return;
        }
        
        if (!data.data || data.data.length === 0) {
            container.innerHTML = '<div class="col-12"><div class="alert alert-warning">No services available for this provider.</div></div>';
            return;
        }
        
        data.data.forEach(service => {
            const div = document.createElement('div');
            div.className = 'col-md-6';
            div.innerHTML = `
                <div class="card h-100 service-card" onclick="selectService(${service.id}, '${service.name.replace(/'/g, "\\'")}', ${service.duration}, ${service.price})">
                    <div class="card-body">
                        <h5 class="card-title">${service.name}</h5>
                        <p class="card-text text-muted">${service.description || 'No description available'}</p>
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-clock me-1"></i>${service.duration} min</span>
                            <span class="text-primary fw-bold">$${parseFloat(service.price).toFixed(2)}</span>
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(div);
        });
    } catch (error) {
        console.error('Error loading services:', error);
        const container = document.getElementById('servicesList');
        container.innerHTML = `<div class="col-12"><div class="alert alert-danger">Failed to load services: ${error.message}</div></div>`;
        showAlert('Failed to load services', 'danger');
    }
}

function selectService(id, name, duration, price) {
    // Remove previous selection
    document.querySelectorAll('.service-card').forEach(card => {
        card.classList.remove('border-primary', 'bg-light');
    });
    
    // Highlight selected
    event.currentTarget.closest('.service-card').classList.add('border-primary', 'bg-light');
    
    bookingData.serviceId = id;
    bookingData.serviceName = name;
    bookingData.serviceDuration = duration;
    bookingData.servicePrice = price;
    
    document.getElementById('step2Next').disabled = false;
}

document.getElementById('appointmentDate').addEventListener('change', async (e) => {
    bookingData.date = e.target.value;
    await loadTimeSlots();
});

async function loadTimeSlots() {
    const container = document.getElementById('timeSlotsContainer');
    container.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
    
    try {
        const response = await fetch(`/api/timeslots?provider_id=${bookingData.providerId}&date=${bookingData.date}&status=available`);
        const data = await response.json();
        
        if (data.data.length === 0) {
            container.innerHTML = '<div class="alert alert-warning">No available time slots for this date.</div>';
            return;
        }
        
        container.innerHTML = '<h6 class="mb-3">Available Time Slots:</h6>';
        const slotsGrid = document.createElement('div');
        slotsGrid.className = 'row g-2';
        
        data.data.forEach(slot => {
            const div = document.createElement('div');
            div.className = 'col-md-3 col-sm-4 col-6';
            const startTime = formatTime(slot.start_time);
            const endTime = formatTime(slot.end_time);
            
            div.innerHTML = `
                <button class="btn btn-outline-primary w-100 timeslot-btn" 
                        onclick="selectTimeSlot(${slot.id}, '${slot.start_time}', '${slot.end_time}')">
                    ${startTime} - ${endTime}
                </button>
            `;
            slotsGrid.appendChild(div);
        });
        
        container.appendChild(slotsGrid);
    } catch (error) {
        container.innerHTML = '<div class="alert alert-danger">Failed to load time slots</div>';
    }
}

function selectTimeSlot(id, startTime, endTime) {
    document.querySelectorAll('.timeslot-btn').forEach(btn => {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-outline-primary');
    });
    
    event.target.classList.remove('btn-outline-primary');
    event.target.classList.add('btn-primary');
    
    bookingData.timeslotId = id;
    bookingData.startTime = startTime;
    bookingData.endTime = endTime;
    
    document.getElementById('step3Next').disabled = false;
}

function formatTime(time24) {
    const [hours, minutes] = time24.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour % 12 || 12;
    return `${hour12}:${minutes} ${ampm}`;
}

function nextStep(step) {
    // Validate current step before proceeding
    if (step === 2 && !bookingData.providerId) {
        showAlert('Please select a provider first', 'warning');
        return;
    }
    
    if (step === 3 && !bookingData.serviceId) {
        showAlert('Please select a service first', 'warning');
        return;
    }
    
    if (step === 4 && !bookingData.timeslotId) {
        showAlert('Please select a time slot first', 'warning');
        return;
    }
    
    console.log('Moving to step', step, 'with data:', bookingData);
    
    // Hide all steps
    document.querySelectorAll('.booking-step').forEach(s => s.style.display = 'none');
    
    // Show current step
    document.getElementById('step' + step).style.display = 'block';
    
    // Update indicators
    for (let i = 1; i <= 4; i++) {
        const indicator = document.querySelector(`#step${i}-indicator .rounded-circle`);
        if (i < step) {
            indicator.className = 'rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-2';
        } else if (i === step) {
            indicator.className = 'rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2';
        } else {
            indicator.className = 'rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center mb-2';
        }
    }
    
    // Load data for step
    if (step === 2) {
        loadServices();
    } else if (step === 3) {
        loadTimeSlots();
    } else if (step === 4) {
        updateSummary();
    }
}

function prevStep(step) {
    nextStep(step);
}

function updateSummary() {
    document.getElementById('summaryProvider').textContent = bookingData.providerName;
    document.getElementById('summaryService').textContent = bookingData.serviceName;
    document.getElementById('summaryDate').textContent = new Date(bookingData.date).toLocaleDateString('en-US', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
    document.getElementById('summaryTime').textContent = `${formatTime(bookingData.startTime)} - ${formatTime(bookingData.endTime)}`;
    document.getElementById('summaryDuration').textContent = `${bookingData.serviceDuration} minutes`;
    document.getElementById('summaryPrice').textContent = `$${parseFloat(bookingData.servicePrice).toFixed(2)}`;
}

async function confirmBooking() {
    const button = event.target;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Booking...';
    
    try {
        const response = await fetch('/api/appointments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                provider_id: bookingData.providerId,
                service_id: bookingData.serviceId,
                timeslot_id: bookingData.timeslotId,
                notes: document.getElementById('notes').value
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Appointment booked successfully!', 'success');
            setTimeout(() => {
                window.location.href = '/confirmation';
            }, 1500);
        } else {
            showAlert(data.error, 'danger');
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-check me-2"></i>Confirm Booking';
        }
    } catch (error) {
        showAlert('Failed to book appointment', 'danger');
        button.disabled = false;
        button.innerHTML = '<i class="fas fa-check me-2"></i>Confirm Booking';
    }
}
</script>

<style>
.service-card {
    cursor: pointer;
    transition: all 0.3s;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.timeslot-btn {
    transition: all 0.3s;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\projects\hungrybphp\laraproj\resources\views/user/book-appointment.blade.php ENDPATH**/ ?>
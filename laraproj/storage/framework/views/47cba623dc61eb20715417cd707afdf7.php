

<?php $__env->startSection('title', 'Booking Confirmed - Appointment Booking'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg text-center">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                    </div>
                    <h2 class="mb-3">Appointment Confirmed!</h2>
                    <p class="lead text-muted mb-4">
                        Your appointment has been successfully booked. You will receive a confirmation email shortly.
                    </p>
                    
                    <div class="alert alert-info text-start mb-4">
                        <h6 class="alert-heading">What's Next?</h6>
                        <ul class="mb-0 ps-3">
                            <li>Check your email for confirmation details</li>
                            <li>You can view your appointment in your dashboard</li>
                            <li>You can cancel or reschedule if needed</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                        </a>
                        <a href="<?php echo e(route('book.appointment')); ?>" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-plus me-2"></i>Book Another
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\projects\hungrybphp\laraproj\resources\views/user/confirmation.blade.php ENDPATH**/ ?>
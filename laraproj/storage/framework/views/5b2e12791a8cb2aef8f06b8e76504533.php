

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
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
                            <h3 class="mb-0"><?php echo e($totalAppointments); ?></h3>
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
                            <h3 class="mb-0"><?php echo e($totalProviders); ?></h3>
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
                            <h3 class="mb-0"><?php echo e($totalServices); ?></h3>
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
                            <h3 class="mb-0"><?php echo e($todayAppointments); ?></h3>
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
                            <a href="<?php echo e(route('admin.providers')); ?>" class="btn btn-outline-primary w-100">
                                <i class="fas fa-user-md me-2"></i>Manage Providers
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.services')); ?>" class="btn btn-outline-success w-100">
                                <i class="fas fa-concierge-bell me-2"></i>Manage Services
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.timeslots')); ?>" class="btn btn-outline-info w-100">
                                <i class="fas fa-clock me-2"></i>Manage Time Slots
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo e(route('admin.appointments')); ?>" class="btn btn-outline-warning w-100">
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
            <?php if($recentAppointments->count() > 0): ?>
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
                            <?php $__currentLoopData = $recentAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>#<?php echo e($appointment->id); ?></td>
                                <td><?php echo e($appointment->user->name); ?></td>
                                <td><?php echo e($appointment->provider->name); ?></td>
                                <td><?php echo e($appointment->service->name); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($appointment->start_time)->format('g:i A')); ?></td>
                                <td>
                                    <?php if($appointment->status === 'confirmed'): ?>
                                        <span class="badge bg-primary">Confirmed</span>
                                    <?php elseif($appointment->status === 'cancelled'): ?>
                                        <span class="badge bg-danger">Cancelled</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                    <p>No recent appointments</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\projects\hungrybphp\laraproj\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
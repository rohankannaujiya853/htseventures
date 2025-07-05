<?php $__env->startSection('title','dashboard'); ?>
<?php $__env->startSection('content'); ?>

<style>
    .page-breadcrumb img {
        object-fit: cover;
        /* border: 2px solid #ccc; */
        scale: 1.5;
        margin-right:1.2rem
    }
    .badge {
        font-size: 0.75rem;
        padding: 5px 10px;
    }

    a.text-primary:hover {
    color: #0a58ca; /* darker blue */
    text-decoration: underline;
}
</style>






<div class="page-breadcrumb mb-4">
    <div class="row">
        <div class="col-md-12 d-flex align-items-center bg-white px-4 py-5 shadow-sm rounded-3 mt-4 flex-wrap justify-content-between">

            <!-- 🖼 Profile Picture -->
            <div class="d-flex align-items-center" style="gap: 20px;">
                <div>
                    <?php if($user->profile_image): ?>
                        <img src="<?php echo e(asset('storage/profile/'.$user->profile_image)); ?>" alt="Profile"
                            class="rounded-circle shadow" width="70" height="70" style="object-fit: cover;">
                    <?php else: ?>
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ4vJ_OWTlIYgn3gct91ug8z51tPL0y_Dhf5Q&s"
                            alt="Default User" class="rounded-circle shadow" width="70" height="70" style="object-fit: cover;">
                    <?php endif; ?>
                </div>

                <!-- 🧾 User Info -->
                <!-- 🧾 User Info -->
<div>
    <h3 class="text-dark fw-bold mb-3" style="font-size: 1.7rem;"> 
        <?php if($user->role == 'admin'): ?>
            👋 Welcome Admin, <span style="color: #FF4F70"><?php echo e($user->name); ?></span>!
        <?php else: ?>
            👋 Welcome Back, <span style="color: #FF4F70"><?php echo e($user->name); ?></span>!
        <?php endif; ?>
    </h3>

    <?php if($user->role == 'member'): ?>
        <div class="d-flex flex-wrap" style="gap: 15px;">
            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">
                🆔 Member ID: <strong><?php echo e($user->memberId); ?></strong>
            </span>
            <span class="badge <?php echo e($user->status == 'active' ? 'bg-success' : 'bg-danger'); ?> px-3 py-2 rounded-pill fs-6">
                🔐 <?php echo e(ucfirst($user->status)); ?>

            </span>
        </div>
    <?php endif; ?>
</div>

            </div>

            <!-- 👉 Right-Aligned Links (Only if Inactive) -->
            

            <?php if($user->role == 'member' && $user->status === 'inactive'): ?>
    <div class="text-end mt-3 mt-md-0">

        
        <?php if(!$referralPaid): ?>
            <div class="mb-2">
                <a href="<?php echo e(route('payment.form', $user->id)); ?>"
                   class="text-decoration-none text-primary fw-semibold d-inline-flex align-items-center fs-5">
                    <i class="fas fa-link me-2"></i> Click here to pay your Referral
                </a>
            </div>
        <?php else: ?>
            <div class="mb-2">
                <a href="<?php echo e(route('payment.history')); ?>"
                   class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center fs-5">
                    <i class="fas fa-history me-2"></i> View Referral Payment History
                </a>
            </div>
        <?php endif; ?>

        
        <?php if(!$uplinePaid): ?>
            <div class="mb-2">
                <a href="<?php echo e(route('upline.payment.form')); ?>"
                   class="text-decoration-none text-success fw-semibold d-inline-flex align-items-center fs-5">
                    <i class="fas fa-level-up-alt me-2"></i> Click here to pay your Upline
                </a>
            </div>
        <?php else: ?>
            <div>
                <a href="<?php echo e(route('payment.detail.history')); ?>?type=upline"
                   class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center fs-5">
                    <i class="fas fa-history me-2"></i> View Upline Payment History
                </a>
            </div>
        <?php endif; ?>

    </div>
<?php endif; ?>


        </div>
    </div>
</div>






<div class="container-fluid">

   
<?php if(auth()->guard()->check()): ?>
    
    <?php if(Auth::user()->role == 'member'): ?>
    <div class="row">
        
        <div class="col-sm-6 col-lg-3">
            <div class="card border-end shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="d-inline-flex align-items-center">
                                <h2 class="text-dark mb-1 font-weight-medium"><?php echo e($noOfPins); ?></h2>
                                <span class="badge bg-primary font-12 text-white font-weight-medium rounded-pill ms-2 d-lg-block d-md-none">
                                    +<?php echo e(number_format(($noOfPins * 100) / max($noOfPins + 1, 1), 2)); ?>%
                                </span>
                            </div>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Total Pins</h6>
                        </div>
                        <div class="ms-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="credit-card"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-sm-6 col-lg-3">
            <div class="card border-end shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 w-100 text-truncate font-weight-medium">
                                ₹<?php echo e(number_format($totalAmount, 2)); ?>

                            </h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Total Pin Amount</h6>
                        </div>
                        <div class="ms-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="dollar-sign"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-sm-6 col-lg-3">
            <div class="card border-end shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="d-inline-flex align-items-center">
                                <h2 class="text-dark mb-1 font-weight-medium"><?php echo e($usedPins); ?></h2>
                                <span class="badge bg-danger font-12 text-white font-weight-medium rounded-pill ms-2 d-md-none d-lg-block">
                                    -<?php echo e(number_format(($usedPins * 100) / max($noOfPins, 1), 2)); ?>%
                                </span>
                            </div>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Used Pins</h6>
                        </div>
                        <div class="ms-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="file-plus"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 font-weight-medium"><?php echo e($unUsedPins); ?></h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Un-used Pins</h6>
                        </div>
                        <div class="ms-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="globe"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    
<?php elseif(Auth::user()->role == 'admin'): ?>
<div class="row">

    
    <div class="col-12 col-lg-6 col-sm-6 mb-4">
        <div class="card border-end shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h2 class="text-dark mb-1 font-weight-medium"><?php echo e($totalMembers); ?></h2>
                        <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                            Total Members
                            <br>
                            <small class="text-success">+<?php echo e($newMembersThisWeek ?? 0); ?> joined this week</small>
                        </h6>
                    </div>
                    <div class="ms-auto">
                        <span class="opacity-7 text-muted"><i data-feather="users"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12 col-lg-6 col-sm-6 mb-4">
        <div class="card border-end shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h2 class="text-dark mb-1 font-weight-medium"><?php echo e($activeMembers); ?></h2>
                        <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                            Active Members
                            <br>
                            <small class="text-success">
                                <?php echo e(number_format(($activeMembers / max($totalMembers, 1)) * 100, 1)); ?>% of total
                            </small>
                        </h6>
                    </div>
                    <div class="ms-auto">
                        <span class="opacity-7 text-muted"><i data-feather="user-check"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12 col-lg-6 col-sm-6 mb-4">
        <div class="card border-end shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h2 class="text-dark mb-1 font-weight-medium"><?php echo e($inactiveMembers); ?></h2>
                        <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                            Inactive Members
                            <br>
                            <small class="text-danger">
                                <?php echo e(number_format(($inactiveMembers / max($totalMembers, 1)) * 100, 1)); ?>% of total
                            </small>
                        </h6>
                    </div>
                    <div class="ms-auto">
                        <span class="opacity-7 text-muted"><i data-feather="user-x"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    
    
<div class="col-12 col-lg-6 col-sm-6 mb-4">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="text-dark mb-1 font-weight-medium"><?php echo e($pendingRequests); ?></h2>
                    <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                        Member Requests
                        <br>
                        <small class="text-warning"><?php echo e($pendingRequests); ?> pending approvals</small>
                    </h6>
                </div>
                <div class="ms-auto">
                    <span class="opacity-7 text-muted"><i data-feather="inbox"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>


</div>
<?php endif; ?>


<?php endif; ?>


                <?php if(auth()->user()->role == 'admin'): ?>
                
               <?php endif; ?>
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <footer class="footer text-center text-muted">
                All Rights Reserved by Freedash. Designed and Developed by <a
                    href="https://adminmart.com/">Adminmart</a>.
            </footer>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>

<script>
    gsap.from("#main_name", {
         x: 50,            // 50px niche se aayega
        opacity: 0,
        duration: 1.2,
        ease: "power4.out",
        delay: 0.5        // agar thoda delay chahiye
    });
</script>

<?php $__env->stopSection(); ?>



<?php echo $__env->make('master.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\new_project\New_project\resources\views/home/dashboard.blade.php ENDPATH**/ ?>
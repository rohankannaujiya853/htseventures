<?php $__env->startSection('title', 'Edit Member Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="text-center mb-4">
                <h2 class="text-primary fw-bold">
                    <i class="fas fa-user-edit me-2"></i> Edit Member Details
                </h2>
                <hr class="w-25 mx-auto border-primary">
            </div>

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <form action="<?php echo e(route('members.update', $member->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Grid Layout Start -->
                        <div class="row g-4">

                            <!-- Editable Info -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo e($member->name); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo e($member->email); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo e($member->phone); ?>">
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select name="status" id="status" class="form-select shadow-sm" required>
                                    <option value="active" <?php echo e($member->status == 'active' ? 'selected' : ''); ?>>✅ Active</option>
                                    <option value="inactive" <?php echo e($member->status == 'inactive' ? 'selected' : ''); ?>>⛔ Inactive</option>
                                </select>
                            </div>

                            <!-- KYC Fields -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nominee Name</label>
                                <input type="text" name="nominee_name" class="form-control" value="<?php echo e($member->kyc->nominee_name ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Relation</label>
                                <input type="text" name="relation" class="form-control" value="<?php echo e($member->kyc->relation ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Account Holder Name</label>
                                <input type="text" name="account_holder_name" class="form-control" value="<?php echo e($member->kyc->account_holder_name ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Account Number</label>
                                <input type="text" name="account_number" class="form-control" value="<?php echo e($member->kyc->account_number ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">IFSC Code</label>
                                <input type="text" name="ifsc_code" class="form-control" value="<?php echo e($member->kyc->ifsc_code ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Bank Name</label>
                                <input type="text" name="bank_name" class="form-control" value="<?php echo e($member->kyc->bank_name ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Branch Name</label>
                                <input type="text" name="branch_name" class="form-control" value="<?php echo e($member->kyc->branch_name ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Aadhaar Number</label>
                                <input type="text" name="aadhaar_number" class="form-control" value="<?php echo e($member->kyc->aadhaar_number ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">PAN Number</label>
                                <input type="text" name="pan_number" class="form-control" value="<?php echo e($member->kyc->pan_number ?? ''); ?>">
                            </div>

                        </div>
                        <!-- Grid Layout End -->

                        <!-- Buttons -->
                        <div class="text-center d-flex justify-content-center gap-3 mt-4">
                            <button type="submit" class="btn btn-success px-4 rounded-pill" title="Update">
                                <i class="fas fa-save me-1"></i> Update
                            </button>
                            <a href="<?php echo e(route('members.view.all')); ?>" class="btn btn-secondary px-4 rounded-pill" title="Back">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\new_project\New_project\resources\views/user_member/member_edit.blade.php ENDPATH**/ ?>
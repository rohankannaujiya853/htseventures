<?php $__env->startSection('title','change-password'); ?>
<?php $__env->startSection('content'); ?>

<!-- ✅ Styling -->
<style>
  .form-group {
    position: relative;
    margin-bottom: 2rem;
  }

  .form-group .icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: #495057;
  }

  .form-control {
    width: 100%;
    padding: 10px 10px 10px 35px;
    border-radius: 8px;
    border: 1px solid #ced4da;
    background-color: #fff;
    color: #000;
  }

  

  .dashboard-link {
    text-align: left;
  }

  .dashboard-link a {
    color: #007bff;
    text-decoration: none;
    font-weight: bold;
  }

  .dashboard-link a:hover {
    text-decoration: underline;
  }
</style>

<div class="container" style="color: #111; padding: 20px; margin-top: 50px; margin-bottom: 50px; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);">
  <div class="form-container" id="formBox">

  <!-- ✅ Back to Dashboard Icon at top-right -->
<div class="dashboard-link">
  <a href="<?php echo e(route('dashboard')); ?>">
    <i class="fas fa-arrow-circle-left" style="font-size: 2rem; color: #1380ed;"></i>
  </a>
</div>


    <!-- ✅ Title -->
    <h1 class="text-center mb-4">🔑 Change Password</h1>

    <!-- ✅ Form Start -->
    <form action="<?php echo e(route('password.update')); ?>" method="POST">
      <?php echo csrf_field(); ?>

      <?php if($errors->any()): ?>
        <div class="alert alert-danger"><ul>
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul></div>
      <?php endif; ?>

      <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
      <?php if(session('error')): ?><div class="alert alert-danger"><?php echo e(session('error')); ?></div><?php endif; ?>

      <!-- Current Password -->
      <div class="form-group">
        <span class="icon">🔒</span>
        <input type="password" class="form-control bg-white text-black" name="current_password" placeholder="Current Password" required />
      </div>

      <!-- New Password -->
      <div class="form-group">
        <span class="icon">🔑</span>
        <input type="password" class="form-control bg-white text-black" name="new_password" placeholder="New Password" required />
      </div>

      <!-- Confirm New Password -->
      <div class="form-group">
        <span class="icon">🔑</span>
        <input type="password" class="form-control bg-white text-black" name="new_password_confirmation" placeholder="Confirm New Password" required />
      </div>

      <button type="submit" class="btn btn-block btn-success mb-2" id="submitBtn">Update Password</button>
    </form>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('master.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\new_project\New_project\resources\views/auth/changepassword.blade.php ENDPATH**/ ?>
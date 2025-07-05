<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <style>
    body {
      background: #f7f7f7;
      font-family: 'Poppins', sans-serif;
    }

    .form-container {
      max-width: 500px;
      margin: 80px auto;
      background: #fff;
      padding: 40px 30px;
      border-top: 5px solid #f97316;
      border-bottom: 5px solid #f97316;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .form-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .form-title {
      font-weight: 700;
      color: #343a40;
    }

    .form-subtitle {
      font-size: 0.9rem;
      color: #6b7280;
    }

    .form-group {
      position: relative;
      margin-bottom: 25px;
    }

    .form-group .emoji-icon {
      position: absolute;
      top: 10px;
      left: 12px;
    }

    .form-group input {
      padding-left: 36px;
    }

    .submit-btn {
      background-color: #ff9244;
      color: #fff;
      font-weight: 600;
      padding: 12px;
      border-radius: 8px;
      width: 100%;
      border: none;
    }

    .submit-btn:hover {
      background-color: #e26e1a;
    }

    .form-footer {
      text-align: left;
      margin-top: 20px;
    }

    .form-footer a {
      color: #ff9244;
      font-weight: 500;
      text-decoration: none;
    }

    .form-footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="form-container" id="formBox">
    <div class="form-header">
      <h2 class="form-title">Login</h2>
      <p class="form-subtitle">Login to your account</p>
    </div>

    <form action="<?php echo e(route('login.submit')); ?>" method="POST">
      <?php echo csrf_field(); ?>

      
      <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" id="alertBox">
          <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
      <?php endif; ?>

      
      <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" id="alertBox">
          <?php echo e(session('success')); ?>

        </div>
      <?php endif; ?>

      
      <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" id="alertBox">
          <?php echo e(session('error')); ?>

        </div>
      <?php endif; ?>

      <div class="form-group">
        <span class="emoji-icon">👤</span>
        <input type="text" name="memberId" class="form-control" placeholder="Enter Member ID" value="<?php echo e(old('memberId')); ?>" required>
      </div>

      <div class="form-group">
        <span class="emoji-icon">🔒</span>
        <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
      </div>

      <div class="form-group form-check d-flex align-items-center">
  <input type="checkbox" class="form-check-input mr-2" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
  <label class="form-check-label mb-0 d-flex align-items-center" for="remember">
    Remember me <span style="margin-left: 8px;">🔔</span>
  </label>
</div>


      <button type="submit" class="submit-btn">Login →</button>

      <div class="form-footer mt-3">
        Don’t have an account? <a href="<?php echo e(route('register.show')); ?>">Register here</a>
      </div>
    </form>
  </div>
</div>

<script>
  gsap.from("#formBox", {
    duration: 1.2,
    opacity: 0,
    y: 40,
    ease: "power2.out"
  });

  gsap.from("#formBox .form-group, .submit-btn, .form-footer", {
    duration: 0.8,
    y: 30,
    autoAlpha: 0,
    stagger: 0.2,
    delay: 0.3
  });

  // Auto-hide alert after 5 seconds
  setTimeout(() => {
    const alertBox = document.getElementById('alertBox');
    if (alertBox) {
      gsap.to(alertBox, {
        duration: 1,
        opacity: 0,
        height: 0,
        margin: 0,
        padding: 0,
        onComplete: () => alertBox.remove()
      });
    }
  }, 5000);
</script>

</body>
</html>
<?php /**PATH C:\Users\Admin\Desktop\new_project\New_project\resources\views/auth/login.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'PIN Request'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-2 bg-transparent">
        <div class="card-body p-5">
            <h2 class="mb-4 text-info text-center fw-bold">📩 Request for E-PIN</h2>

            <?php if(session('success')): ?>
                <div class="alert alert-success text-center"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('pin.request.store')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <!-- 🆔 Member ID -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">🆔 Member ID</label>
                    <input type="text" name="member_id" class="form-control form-control-lg" value="<?php echo e(auth()->user()->memberId); ?>" readonly>
                </div>

                <!-- 👤 Member Name -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">🙍 Member Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" value="<?php echo e(auth()->user()->name); ?>" readonly>
                </div>

                <!-- 🔢 Quantity -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">🔢 Quantity (How many PINs?)</label>
                    <input type="number" name="quantity" class="form-control form-control-lg" required min="1">
                </div>

                <!-- 💵 Amount -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">💵 Amount (INR)</label>
                    <input type="number" step="0.01" name="amount" class="form-control form-control-lg" placeholder="Enter amount">
                </div>

                <!-- 🔁 Transaction ID -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">🔁 Transaction ID</label>
                    <input type="text" name="transaction_id" class="form-control form-control-lg" placeholder="Enter transaction ID">
                </div>

                <!-- 🖼 Screenshot Upload -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">🖼 Upload Screenshot (jpg, png)</label>
                    <input type="file" name="screenshot" id="screenshot" class="form-control form-control-lg" accept="image/*">
                </div>

                <!-- 🖼 Screenshot Preview with View Button -->
                <div class="mb-4 text-center" id="previewBox" style="display: none;">
                    <img id="screenshotPreview" src="#" alt="Preview" style="max-width: 300px;" class="img-thumbnail rounded shadow-sm mb-2">

                    <div>
                        <a href="#" id="viewFullImage" class="btn btn-sm btn-outline-info" target="_blank">
                            🔍 View Full
                        </a>
                    </div>
                </div>

                <!-- 📝 Message -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">📝 Message (Optional)</label>
                    <textarea name="message" class="form-control form-control-lg" rows="3"></textarea>
                </div>

                <!-- Submit Button -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">📨 Submit PIN Request</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    document.getElementById('screenshot').addEventListener('change', function(event) {
        const preview = document.getElementById('screenshotPreview');
        const viewLink = document.getElementById('viewFullImage');
        const previewBox = document.getElementById('previewBox');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                viewLink.href = e.target.result;
                previewBox.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '#';
            viewLink.href = '#';
            previewBox.style.display = 'none';
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\new_project\New_project\resources\views/pin_request/pin_request_form.blade.php ENDPATH**/ ?>
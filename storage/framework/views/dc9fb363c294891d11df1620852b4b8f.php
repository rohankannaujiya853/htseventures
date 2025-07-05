<?php $__env->startSection('title', 'All Members'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5" id="memberListBox">

    <h2 class="mb-4 text-center text-primary font-weight-bold">🔍 All Members</h2>

    <!-- ✅ Session Alert -->
    <?php if(session('success')): ?>
        <div class="alert alert-success text-center">
            <?php echo e(session('success')); ?>

        </div>
    <?php elseif(session('error')): ?>
        <div class="alert alert-danger text-center">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- ✅ Search Box -->
    <div class="form-inline justify-content-center mb-4">
        <div class="form-group w-100">
            <input type="text" id="liveSearch" class="form-control form-control-lg w-100" placeholder="Search by Name / Email / Phone / ID">
        </div>
    </div>

    <!-- ✅ Members Table -->
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover table-striped">
            <thead class="thead-dark text-center">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Member ID</th>
                    <th>Country</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="membersTable" class="text-center">
                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($member->name); ?></td>
                        <td><?php echo e($member->email); ?></td>
                        <td><?php echo e($member->phone); ?></td>
                        <td><?php echo e($member->memberId); ?></td>
                        <td><?php echo e($member->country); ?></td>
                        <td>
                            <span class="badge badge-<?php echo e($member->status == 'active' ? 'success' : 'danger'); ?>">
                                <?php echo e(ucfirst($member->status)); ?>

                            </span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('members.edit', $member->id)); ?>" class="btn btn-sm btn-primary">✏️ Edit</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <!-- ✅ Custom Pagination -->
    <div class="d-flex justify-content-center mt-3" id="paginationLinks">
        <?php echo str_replace(['svg', 'class="w-5 h-5"'], ['span', ''], $members->links()); ?>

    </div>

</div>

<!-- ✅ AJAX Live Search -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#liveSearch').on('keyup', function () {
        let searchText = $(this).val();

        $.ajax({
            url: '<?php echo e(route("members.live.search")); ?>',
            method: 'GET',
            data: { search: searchText },
            success: function (res) {
                $('#paginationLinks').hide();

                let html = '';
                if (res.length > 0) {
                    res.forEach(function (member) {
                        html += `<tr>
                            <td>${member.name}</td>
                            <td>${member.email}</td>
                            <td>${member.phone}</td>
                            <td>${member.memberId}</td>
                            <td>${member.country}</td>
                            <td>
                                <span class="badge badge-${member.status === 'active' ? 'success' : 'danger'}">
                                    ${member.status.charAt(0).toUpperCase() + member.status.slice(1)}
                                </span>
                            </td>
                            <td>
                                <a href="/members/${member.id}/edit" class="btn btn-sm btn-primary">✏️ Edit</a>
                            </td>
                        </tr>`;
                    });
                } else {
                    html = `<tr><td colspan="7" class="text-center text-danger">No members found.</td></tr>`;
                }

                $('#membersTable').html(html);
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    @media (max-width: 576px) {
        h2 {
            font-size: 1.3rem;
        }

        .form-control-lg {
            font-size: 1rem;
            padding: 0.6rem 0.8rem;
        }

        table th, table td {
            font-size: 0.85rem;
            padding: 6px;
        }
    }

    .table th, .table td {
        vertical-align: middle;
    }

    .badge {
        padding: 0.4em 0.7em;
        font-size: 0.75rem;
    }

    .alert {
        font-weight: 500;
        font-size: 0.95rem;
    }
</style>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('master.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\new_project\New_project\resources\views/user_member/view_all_members.blade.php ENDPATH**/ ?>
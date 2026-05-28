<?php $__env->startSection('admin_content'); ?>
<div class="section-header"><div><h1>Edit User</h1><p>Update user role and details</p></div></div>
<?php echo $__env->make('components.errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="card">
    <form method="POST" action="<?php echo e(route('admin.users.update', $user)); ?>" class="form-stack">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <label>Name</label>
        <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
        <label>Role</label>
        <select name="role" required>
            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($role->name); ?>" <?php if(old('role', $user->roles->first()?->name) === $role->name): echo 'selected'; endif; ?>><?php echo e($role->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <div class="form-actions">
            <button type="submit" class="primary-btn">Save</button>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="secondary-btn">Cancel</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\GAURAVKUMAR\Downloads\product_management_system_fixed\product_management_system\resources\views/admin/users/edit.blade.php ENDPATH**/ ?>
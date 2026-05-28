<?php $__env->startSection('content'); ?>
<div class="admin-shell">
    <aside class="sidebar">
        
        <h3> <?php echo e(auth()->user()->name); ?> Panel</h3>
        <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Admin|Manager')): ?>
            <a href="<?php echo e(route('admin.categories.index')); ?>">Categories</a>
            <a href="<?php echo e(route('admin.products.index')); ?>">Products</a>
        <?php endif; ?>
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'Admin')): ?>
            <a href="<?php echo e(route('admin.users.index')); ?>">Users</a>
        <?php endif; ?>
    </aside>
    <section class="admin-content">
        <?php echo $__env->yieldContent('admin_content'); ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\GAURAVKUMAR\Downloads\product_management_system_fixed\product_management_system\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
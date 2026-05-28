<?php $__env->startSection('admin_content'); ?>
<div class="section-header">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome back, <?php echo e(auth()->user()->name); ?></p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card"><span>Products</span><strong><?php echo e($productsCount); ?></strong></div>
    <div class="stat-card"><span>Categories</span><strong><?php echo e($categoriesCount); ?></strong></div>
    <div class="stat-card"><span>Users</span><strong><?php echo e($usersCount); ?></strong></div>
</div>

<div class="card">
    <h2>Latest Products</h2>
    <table class="table">
        <thead>
            <tr><th>Name</th><th>Category</th><th>Price</th></tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($product->name); ?></td>
                    <td><?php echo e($product->category?->name); ?></td>
                    <td>₹<?php echo e(number_format($product->price, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3">No products found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\GAURAVKUMAR\Downloads\product_management_system_fixed\product_management_system\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
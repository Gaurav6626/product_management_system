<?php $__env->startSection('content'); ?>
<section class="hero">
    <div>
        <h1>Our Products</h1>
    </div>
</section>

<div class="filter-bar">
    <a href="<?php echo e(route('home')); ?>" class="<?php echo e(!$selectedCategory ? 'active' : ''); ?>">All</a>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('home', ['category' => $category->slug])); ?>" class="<?php echo e($selectedCategory === $category->slug ? 'active' : ''); ?>"><?php echo e($category->name); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="product-grid">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('products.show', $product)); ?>" class="product-card">
            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>">
            <div>
                <span><?php echo e($product->category?->name); ?></span>
                <h2><?php echo e($product->name); ?></h2>
                <strong>₹<?php echo e(number_format($product->price, 2)); ?></strong>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card">No products found.</div>
    <?php endif; ?>
</div>

<?php echo e($products->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\GAURAVKUMAR\Downloads\product_management_system_fixed\product_management_system\resources\views/frontend/products/index.blade.php ENDPATH**/ ?>
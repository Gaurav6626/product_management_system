<?php $__env->startSection('content'); ?>
<div class="product-detail">
    <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>">
    <div>
        <span><?php echo e($product->category?->name); ?></span>
        <h1><?php echo e($product->name); ?></h1>
        <strong>₹<?php echo e(number_format($product->price, 2)); ?></strong>
        <p><?php echo e($product->description); ?></p>
        <a href="<?php echo e(route('home')); ?>" class="secondary-btn">Back to Products</a>
    </div>
</div>

<?php if($relatedProducts->count()): ?>
    <div class="section-header"><div><h2>Related Products</h2></div></div>
    <div class="product-grid small-grid">
        <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('products.show', $relatedProduct)); ?>" class="product-card">
                <img src="<?php echo e($relatedProduct->image_url); ?>" alt="<?php echo e($relatedProduct->name); ?>">
                <div>
                    <span><?php echo e($relatedProduct->category?->name); ?></span>
                    <h2><?php echo e($relatedProduct->name); ?></h2>
                    <strong>₹<?php echo e(number_format($relatedProduct->price, 2)); ?></strong>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\GAURAVKUMAR\Downloads\product_management_system_fixed\product_management_system\resources\views/frontend/products/show.blade.php ENDPATH**/ ?>
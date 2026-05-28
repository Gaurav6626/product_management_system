<?php $__env->startSection('content'); ?>
<div class="auth-card">
    <h1>Login</h1>
    <?php echo $__env->make('components.errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <form method="POST" action="<?php echo e(route('login')); ?>" class="form-stack">
        <?php echo csrf_field(); ?>
        <label>Email</label>
        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <label class="checkbox-row">
            <input type="checkbox" name="remember" value="1">
            <span>Remember me</span>
        </label>
        <button type="submit" class="primary-btn">Login</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\GAURAVKUMAR\Downloads\product_management_system_fixed\product_management_system\resources\views/auth/login.blade.php ENDPATH**/ ?>
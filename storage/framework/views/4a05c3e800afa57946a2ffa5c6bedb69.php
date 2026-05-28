<!DOCTYPE html>
<html lang="en">
<style>
    .user-dropdown {
        position: relative;
        display: inline-block;
    }

    .user-dropdown-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        font: inherit;
        color: inherit;
        padding: 8px 10px;
    }

    .user-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 100%;
        min-width: 130px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        z-index: 999;
    }

    .user-dropdown:hover .user-dropdown-menu {
        display: block;
    }

    .user-dropdown-menu form {
        margin: 0;
    }

    .user-dropdown-menu button {
        width: 100%;
        background: transparent;
        border: none;
        padding: 10px 14px;
        text-align: left;
        cursor: pointer;
        font: inherit;
        color: #111827;
    }

    .user-dropdown-menu button:hover {
        background: #f3f4f6;
    }
</style>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name')); ?></title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>
    <nav class="topbar">
        <a href="<?php echo e(route('home')); ?>" class="brand">Product Management</a>

        <div class="navlinks">
            <a href="<?php echo e(route('home')); ?>">Products</a>

            <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->hasAnyRole(['Admin', 'Manager'])): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
            <?php endif; ?>

            <div class="user-dropdown">
                <button type="button" class="user-dropdown-btn">
                    <?php echo e(auth()->user()->name); ?> ▾
                </button>

                <div class="user-dropdown-menu">
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
            <?php else: ?>
            <a href="<?php echo e(route('login')); ?>">Login</a>
            <a href="<?php echo e(route('register')); ?>" class="primary-link">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="page">
        <?php if(session('success')): ?>
        <div class="alert success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
        <div class="alert danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\Users\GAURAVKUMAR\Downloads\product_management_system_fixed\product_management_system\resources\views/layouts/app.blade.php ENDPATH**/ ?>
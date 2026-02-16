<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'FB-TG Bot Dashboard'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-900 text-white flex flex-col">
            <div class="p-4 text-center border-b border-indigo-800">
                <h1 class="text-2xl font-bold">
                    <i class="fab fa-telegram"></i> 
                    <i class="fab fa-facebook"></i>
                    Bot Dashboard
                </h1>
            </div>
            
            <nav class="flex-1 p-4 space-y-2">
                <a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-3 rounded hover:bg-indigo-800 transition <?php echo e(request()->routeIs('dashboard') ? 'bg-indigo-800' : ''); ?>">
                    <i class="fas fa-chart-line mr-2"></i> Dashboard
                </a>
                <a href="<?php echo e(route('messages.index')); ?>" class="block px-4 py-3 rounded hover:bg-indigo-800 transition <?php echo e(request()->routeIs('messages.*') ? 'bg-indigo-800' : ''); ?>">
                    <i class="fas fa-comments mr-2"></i> Messages
                </a>
                <a href="<?php echo e(route('publish.queue')); ?>" class="block px-4 py-3 rounded hover:bg-indigo-800 transition <?php echo e(request()->routeIs('publish.*') ? 'bg-indigo-800' : ''); ?>">
                    <i class="fas fa-paper-plane mr-2"></i> Publish Queue
                </a>
                <a href="<?php echo e(route('dashboard.analytics')); ?>" class="block px-4 py-3 rounded hover:bg-indigo-800 transition <?php echo e(request()->routeIs('dashboard.analytics') ? 'bg-indigo-800' : ''); ?>">
                    <i class="fas fa-chart-pie mr-2"></i> Analytics
                </a>
                <a href="<?php echo e(route('settings.index')); ?>" class="block px-4 py-3 rounded hover:bg-indigo-800 transition <?php echo e(request()->routeIs('settings.*') ? 'bg-indigo-800' : ''); ?>">
                    <i class="fas fa-cog mr-2"></i> Settings
                </a>
            </nav>
            
            <div class="p-4 border-t border-indigo-800">
                <div class="text-sm text-indigo-300">
                    <p>Laravel <?php echo e(app()->version()); ?></p>
                    <p>PHP <?php echo e(phpversion()); ?></p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between p-4">
                    <h2 class="text-2xl font-semibold text-gray-800">
                        <?php echo $__env->yieldContent('header', 'Dashboard'); ?>
                    </h2>
                    <div class="flex items-center space-x-4">
                        <form action="<?php echo e(route('messages.sync')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                <i class="fas fa-sync-alt mr-2"></i> Sync Telegram
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Alerts -->
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 m-4 rounded relative" role="alert">
                    <span class="block sm:inline"><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 m-4 rounded relative" role="alert">
                    <span class="block sm:inline"><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\fbtgbot\resources\views\layouts\app.blade.php ENDPATH**/ ?>
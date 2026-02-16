

<?php $__env->startSection('title', 'Publish Queue'); ?>
<?php $__env->startSection('header', 'Publish Queue'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold">Approved Messages Ready to Publish</h3>
                <p class="text-gray-600 text-sm mt-1"><?php echo e($approvedMessages->total()); ?> messages in queue</p>
            </div>
            <form id="publishAllForm" action="<?php echo e(route('publish.bulk')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php $__currentLoopData = $approvedMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <input type="hidden" name="message_ids[]" value="<?php echo e($message->id); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700" onclick="return confirm('Publish all <?php echo e($approvedMessages->total()); ?> messages?')">
                    <i class="fas fa-paper-plane mr-2"></i> Publish All
                </button>
            </form>
        </div>
    </div>

    <?php if($approvedMessages->count() > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            <?php $__currentLoopData = $approvedMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <?php if($message->media_type && $message->media_files && count($message->media_files) > 0): ?>
                        <div class="h-48 bg-gray-200 overflow-hidden relative">
                            <?php if($message->media_type === 'photo'): ?>
                                <?php if(count($message->media_files) === 1): ?>
                                    <img src="<?php echo e(route('telegram.media', ['fileId' => $message->media_files[0]])); ?>" 
                                         alt="Message media" 
                                         class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="grid grid-cols-2 gap-1 h-full">
                                        <?php $__currentLoopData = array_slice($message->media_files, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fileId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <img src="<?php echo e(route('telegram.media', ['fileId' => $fileId])); ?>" 
                                                 alt="Message media" 
                                                 class="w-full h-full object-cover">
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <?php if(count($message->media_files) > 4): ?>
                                        <div class="absolute bottom-2 right-2 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-xs">
                                            +<?php echo e(count($message->media_files) - 4); ?> more
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-video text-gray-400 text-4xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="p-4">
                        <div class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">
                                <i class="far fa-calendar-alt"></i> <?php echo e($message->telegram_date->format('M d, Y H:i')); ?>

                            </p>
                            <p class="text-gray-800"><?php echo e($message->content ? Str::limit($message->content, 150) : '(Media only - no caption)'); ?></p>
                        </div>

                        <?php if($message->media_type): ?>
                            <div class="mb-3">
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                    <i class="fas fa-<?php echo e($message->media_type === 'photo' ? 'image' : 'video'); ?>"></i>
                                    <?php echo e(ucfirst($message->media_type)); ?>

                                </span>
                            </div>
                        <?php endif; ?>

                        <?php if($message->auto_publish): ?>
                            <div class="mb-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                    <i class="fas fa-robot"></i> Auto-publish enabled
                                </span>
                            </div>
                        <?php endif; ?>

                        <div class="flex space-x-2">
                            <a href="<?php echo e(route('messages.show', $message)); ?>" class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">
                                <i class="fas fa-eye"></i> View
                            </a>

                            <form action="<?php echo e(route('publish.single', $message)); ?>" method="POST" class="flex-1">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                    <i class="fas fa-paper-plane"></i> Publish
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <div class="bg-white rounded-lg shadow p-4">
            <?php echo e($approvedMessages->links()); ?>

        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Messages in Queue</h3>
            <p class="text-gray-500">Approve messages to add them to the publish queue</p>
            <a href="<?php echo e(route('messages.index')); ?>" class="inline-block mt-4 px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                <i class="fas fa-comments mr-2"></i> Go to Messages
            </a>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\fbtgbot\resources\views/publish/queue.blade.php ENDPATH**/ ?>
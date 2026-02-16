

<?php $__env->startSection('title', 'Message Details'); ?>
<?php $__env->startSection('header', 'Message Details'); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Message Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold">Message Content</h3>
                    <?php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'approved' => 'bg-blue-100 text-blue-800',
                            'published' => 'bg-green-100 text-green-800',
                            'rejected' => 'bg-red-100 text-red-800',
                        ];
                    ?>
                    <span class="px-3 py-1 rounded <?php echo e($statusColors[$message->status] ?? 'bg-gray-100 text-gray-800'); ?>">
                        <?php echo e(ucfirst($message->status)); ?>

                    </span>
                </div>

                <?php if($message->media_type && $message->media_files && count($message->media_files) > 0): ?>
                    <div class="mb-4 bg-gray-100 rounded-lg p-4">
                        <?php if($message->media_type === 'photo'): ?>
                            <?php if(count($message->media_files) === 1): ?>
                                <div class="rounded overflow-hidden bg-gray-200">
                                    <img src="<?php echo e(route('telegram.media', ['fileId' => $message->media_files[0]])); ?>" 
                                         alt="Message media" 
                                         class="w-full h-auto max-h-96 object-contain mx-auto">
                                </div>
                            <?php else: ?>
                                <div class="grid grid-cols-2 gap-2 mb-2">
                                    <?php $__currentLoopData = $message->media_files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fileId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rounded overflow-hidden bg-gray-200">
                                            <img src="<?php echo e(route('telegram.media', ['fileId' => $fileId])); ?>" 
                                                 alt="Message media" 
                                                 class="w-full h-auto object-cover" 
                                                 style="max-height: 300px;">
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="flex items-center justify-center h-64 bg-gray-200 rounded">
                                <i class="fas fa-video text-gray-400 text-6xl"></i>
                            </div>
                        <?php endif; ?>
                        <p class="text-sm text-gray-600 mt-2">
                            <i class="fas fa-info-circle"></i> Media Type: <?php echo e(ucfirst($message->media_type)); ?>

                            <?php if(count($message->media_files) > 1): ?>
                                <span class="ml-2">(<?php echo e(count($message->media_files)); ?> images)</span>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-sm font-medium text-gray-700">Caption</h4>
                        <button onclick="toggleEditCaption()" id="editBtn" class="text-sm text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-edit"></i> Edit Caption
                        </button>
                    </div>
                    
                    <!-- Display Mode -->
                    <div id="captionDisplay" class="prose max-w-none">
                        <p class="text-gray-800 whitespace-pre-wrap"><?php echo e($message->content ?? '(No caption - media only)'); ?></p>
                    </div>

                    <!-- Edit Mode -->
                    <form id="captionEditForm" action="<?php echo e(route('messages.update-caption', $message)); ?>" method="POST" class="hidden">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <textarea name="content" rows="6" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Enter caption for Facebook post..."><?php echo e($message->content); ?></textarea>
                        <div class="flex items-center justify-end space-x-2 mt-2">
                            <button type="button" onclick="toggleEditCaption()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                <i class="fas fa-save"></i> Save Caption
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Telegram Date</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?php echo e($message->telegram_date->format('M d, Y H:i:s')); ?></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Message ID</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?php echo e($message->telegram_message_id); ?></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Views</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?php echo e(number_format($message->views)); ?></dd>
                        </div>
                        <?php if($message->published_at): ?>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Published At</dt>
                                <dd class="mt-1 text-sm text-gray-900"><?php echo e($message->published_at->format('M d, Y H:i:s')); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if($message->facebook_post_id): ?>
                            <div class="col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Facebook Post ID</dt>
                                <dd class="mt-1 text-sm text-gray-900"><?php echo e($message->facebook_post_id); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>

            <!-- Publish Logs -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold">Publish History</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $message->publishLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-600">
                                    <?php echo e($log->attempted_at->format('M d, Y H:i:s')); ?>

                                </span>
                                <?php
                                    $logStatusColors = [
                                        'success' => 'bg-green-100 text-green-800',
                                        'failed' => 'bg-red-100 text-red-800',
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                    ];
                                ?>
                                <span class="px-2 py-1 rounded text-xs <?php echo e($logStatusColors[$log->status] ?? 'bg-gray-100 text-gray-800'); ?>">
                                    <?php echo e(ucfirst($log->status)); ?>

                                </span>
                            </div>
                            <?php if($log->error_message): ?>
                                <p class="text-sm text-red-600">
                                    <i class="fas fa-exclamation-triangle"></i> <?php echo e($log->error_message); ?>

                                </p>
                            <?php endif; ?>
                            <?php if($log->facebook_post_id): ?>
                                <p class="text-sm text-gray-600">
                                    Facebook Post: <?php echo e($log->facebook_post_id); ?>

                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-6 text-center text-gray-500">
                            <i class="fas fa-history text-gray-300 text-3xl mb-2"></i>
                            <p>No publish history</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Actions Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Actions</h3>
                <div class="space-y-3">
                    <?php if($message->status === 'pending'): ?>
                        <form action="<?php echo e(route('messages.approve', $message)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                <i class="fas fa-check mr-2"></i> Approve Message
                            </button>
                        </form>

                        <form action="<?php echo e(route('messages.reject', $message)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                <i class="fas fa-times mr-2"></i> Reject Message
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if($message->status === 'approved'): ?>
                        <form action="<?php echo e(route('publish.single', $message)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                <i class="fas fa-paper-plane mr-2"></i> Publish Now
                            </button>
                        </form>
                    <?php endif; ?>

                    <form action="<?php echo e(route('messages.toggle-auto', $message)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full px-4 py-2 <?php echo e($message->auto_publish ? 'bg-purple-600' : 'bg-gray-600'); ?> text-white rounded hover:opacity-90">
                            <i class="fas fa-robot mr-2"></i> 
                            <?php echo e($message->auto_publish ? 'Disable' : 'Enable'); ?> Auto-Publish
                        </button>
                    </form>

                    <form action="<?php echo e(route('messages.destroy', $message)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="w-full px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                            <i class="fas fa-trash mr-2"></i> Delete Message
                        </button>
                    </form>

                    <a href="<?php echo e(route('messages.index')); ?>" class="block w-full px-4 py-2 bg-gray-200 text-gray-800 text-center rounded hover:bg-gray-300">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Messages
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Settings</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Auto-Publish</span>
                        <span class="text-sm font-semibold <?php echo e($message->auto_publish ? 'text-green-600' : 'text-gray-400'); ?>">
                            <?php echo e($message->auto_publish ? 'Enabled' : 'Disabled'); ?>

                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Has Media</span>
                        <span class="text-sm font-semibold <?php echo e($message->media_type ? 'text-green-600' : 'text-gray-400'); ?>">
                            <?php echo e($message->media_type ? 'Yes' : 'No'); ?>

                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function toggleEditCaption() {
        const display = document.getElementById('captionDisplay');
        const form = document.getElementById('captionEditForm');
        const editBtn = document.getElementById('editBtn');
        
        if (form.classList.contains('hidden')) {
            display.classList.add('hidden');
            form.classList.remove('hidden');
            editBtn.classList.add('hidden');
        } else {
            display.classList.remove('hidden');
            form.classList.add('hidden');
            editBtn.classList.remove('hidden');
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\fbtgbot\resources\views/messages/show.blade.php ENDPATH**/ ?>
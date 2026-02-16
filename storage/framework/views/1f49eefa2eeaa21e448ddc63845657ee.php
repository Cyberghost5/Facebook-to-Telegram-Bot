

<?php $__env->startSection('title', 'Settings'); ?>
<?php $__env->startSection('header', 'Settings'); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Settings -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Auto-Publish Settings -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold">Auto-Publish Settings</h3>
                    <p class="text-sm text-gray-600 mt-1">Configure automatic publishing behavior</p>
                </div>
                <form action="<?php echo e(route('settings.update')); ?>" method="POST" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    
                    <div>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" name="auto_publish_enabled" value="1" <?php echo e($settings['auto_publish_enabled'] ? 'checked' : ''); ?> class="rounded">
                            <span class="text-gray-700">Enable Auto-Publish</span>
                        </label>
                        <p class="text-sm text-gray-500 mt-1 ml-7">Automatically publish approved messages to Facebook</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Check Interval (minutes)
                        </label>
                        <input type="number" name="auto_publish_interval" value="<?php echo e($settings['auto_publish_interval']); ?>" min="5" max="1440" class="w-full border-gray-300 rounded-md shadow-sm">
                        <p class="text-sm text-gray-500 mt-1">How often to check for new messages to publish (5-1440 minutes)</p>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <i class="fas fa-save mr-2"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- API Configuration -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold">API Configuration</h3>
                    <p class="text-sm text-gray-600 mt-1">Configure your API credentials</p>
                </div>
                <form action="<?php echo e(route('settings.update')); ?>" method="POST" class="p-6 space-y-6">
                    <?php echo csrf_field(); ?>
                    
                    <!-- Telegram Settings -->
                    <div>
                        <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                            <i class="fab fa-telegram text-blue-500 mr-2"></i> Telegram
                        </h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bot Token</label>
                                <div class="flex items-center space-x-2">
                                    <input type="text" name="telegram_bot_token" value="<?php echo e($settings['telegram_bot_token']); ?>" class="flex-1 border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11">
                                    <button type="button" onclick="testConnection('telegram')" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm whitespace-nowrap">
                                        <i class="fas fa-vial mr-1"></i> Test
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Get from @BotFather on Telegram</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Channel ID</label>
                                <input type="text" name="telegram_channel_id" value="<?php echo e($settings['telegram_channel_id']); ?>" class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="@your_channel_username or -1001234567890">
                                <p class="text-xs text-gray-500 mt-1">Channel username or numeric ID</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facebook Settings -->
                    <div class="pt-4 border-t border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                            <i class="fab fa-facebook text-blue-600 mr-2"></i> Facebook
                        </h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Page ID</label>
                                <div class="flex items-center space-x-2">
                                    <input type="text" name="facebook_page_id" value="<?php echo e($settings['facebook_page_id']); ?>" class="flex-1 border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="123456789012345">
                                    <button type="button" onclick="testConnection('facebook')" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm whitespace-nowrap">
                                        <i class="fas fa-vial mr-1"></i> Test
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Your Facebook Page ID</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Page Access Token</label>
                                <input type="text" name="facebook_page_access_token" value="<?php echo e(config('services.facebook.page_access_token')); ?>" class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="EAAG...">
                                <p class="text-xs text-gray-500 mt-1">Long-lived page access token from Facebook</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <button type="submit" class="w-full px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <i class="fas fa-save mr-2"></i> Save API Configuration
                        </button>
                        <p class="text-xs text-gray-500 mt-2 text-center">
                            <i class="fas fa-info-circle"></i> Changes will be saved to .env file
                        </p>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Info -->
        <div class="space-y-6">
            <!-- System Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">System Status</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Laravel</span>
                        <span class="text-sm font-semibold text-green-600">
                            <i class="fas fa-check-circle"></i> <?php echo e(app()->version()); ?>

                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">PHP</span>
                        <span class="text-sm font-semibold text-green-600">
                            <i class="fas fa-check-circle"></i> <?php echo e(phpversion()); ?>

                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Auto-Publish</span>
                        <span class="text-sm font-semibold <?php echo e($settings['auto_publish_enabled'] ? 'text-green-600' : 'text-gray-400'); ?>">
                            <i class="fas fa-<?php echo e($settings['auto_publish_enabled'] ? 'check' : 'times'); ?>-circle"></i>
                            <?php echo e($settings['auto_publish_enabled'] ? 'Active' : 'Inactive'); ?>

                        </span>
                    </div>
                </div>
            </div>

            <!-- Help & Documentation -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Quick Help</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <h4 class="font-medium text-gray-900 mb-1">Setup Steps:</h4>
                        <ol class="list-decimal list-inside space-y-1 text-gray-600">
                            <li>Configure .env file</li>
                            <li>Run migrations</li>
                            <li>Test connections</li>
                            <li>Sync messages</li>
                            <li>Start publishing!</li>
                        </ol>
                    </div>
                    
                    <div class="pt-3 border-t border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-2">Environment Variables:</h4>
                        <ul class="space-y-1 text-gray-600 text-xs">
                            <li><code class="bg-gray-100 px-1 rounded">TELEGRAM_BOT_TOKEN</code></li>
                            <li><code class="bg-gray-100 px-1 rounded">TELEGRAM_CHANNEL_ID</code></li>
                            <li><code class="bg-gray-100 px-1 rounded">FACEBOOK_PAGE_ID</code></li>
                            <li><code class="bg-gray-100 px-1 rounded">FACEBOOK_PAGE_ACCESS_TOKEN</code></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Test Results Modal -->
    <div id="testResultModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">Connection Test</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="testResultContent" class="mb-4">
                <!-- Result will be inserted here -->
            </div>
            <button onclick="closeModal()" class="w-full px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Close
            </button>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function testConnection(service) {
        const modal = document.getElementById('testResultModal');
        const content = document.getElementById('testResultContent');
        
        content.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin text-2xl text-indigo-600"></i><p class="mt-2 text-gray-600">Testing connection...</p></div>';
        modal.classList.remove('hidden');
        
        fetch(`/settings/test/${service}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                content.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle text-4xl text-green-600 mb-3"></i>
                        <p class="text-lg font-semibold text-gray-900">Connection Successful!</p>
                        <p class="text-sm text-gray-600 mt-2">${data.message}</p>
                    </div>
                `;
            } else {
                content.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-times-circle text-4xl text-red-600 mb-3"></i>
                        <p class="text-lg font-semibold text-gray-900">Connection Failed</p>
                        <p class="text-sm text-gray-600 mt-2">${data.message}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            content.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-times-circle text-4xl text-red-600 mb-3"></i>
                    <p class="text-lg font-semibold text-gray-900">Error</p>
                    <p class="text-sm text-gray-600 mt-2">${error.message}</p>
                </div>
            `;
        });
    }

    function closeModal() {
        document.getElementById('testResultModal').classList.add('hidden');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\fbtgbot\resources\views/settings/index.blade.php ENDPATH**/ ?>
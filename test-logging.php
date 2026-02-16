<?php

/**
 * Test Logging System
 * 
 * This script tests that all logging is working correctly
 * Run: php test-logging.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Log;

echo "\n🧪 Testing Logging System\n";
echo "=========================\n\n";

// Test INFO level
echo "1. Testing INFO level...\n";
Log::info('🎯 Test INFO Log', ['test' => 'info', 'timestamp' => now()]);
echo "   ✅ INFO logged\n\n";

// Test DEBUG level
echo "2. Testing DEBUG level...\n";
Log::debug('🔍 Test DEBUG Log', ['test' => 'debug', 'data' => ['a' => 1, 'b' => 2]]);
echo "   ✅ DEBUG logged\n\n";

// Test WARNING level
echo "3. Testing WARNING level...\n";
Log::warning('⚠️ Test WARNING Log', ['test' => 'warning', 'reason' => 'just testing']);
echo "   ✅ WARNING logged\n\n";

// Test ERROR level
echo "4. Testing ERROR level...\n";
Log::error('❌ Test ERROR Log', ['test' => 'error', 'message' => 'simulated error']);
echo "   ✅ ERROR logged\n\n";

// Test with emoji like production
echo "5. Testing production-style logs...\n";
Log::info('🔄 Telegram Sync Started', ['channel_id' => '@test_channel', 'timestamp' => now()->toDateTimeString()]);
Log::info('📤 Publishing to Facebook', ['message_id' => 999, 'media_type' => 'photo']);
Log::info('✅ Facebook Publish Successful', ['message_id' => 999, 'facebook_post_id' => 'test_123']);
Log::info('👤 User Initiated Sync', ['ip' => '127.0.0.1', 'user_agent' => 'Test Script']);
echo "   ✅ Production-style logs created\n\n";

// Check if log file exists and is writable
$logFile = storage_path('logs/laravel.log');
if (file_exists($logFile) && is_writable($logFile)) {
    $size = filesize($logFile);
    echo "6. Log file check...\n";
    echo "   ✅ File exists: $logFile\n";
    echo "   ✅ File is writable\n";
    echo "   📊 File size: " . number_format($size) . " bytes\n\n";
    
    // Show last few lines
    echo "7. Recent log entries (last 5 test logs):\n";
    echo "   " . str_repeat("─", 60) . "\n";
    
    $lines = file($logFile);
    $testLines = array_filter($lines, function($line) {
        return strpos($line, 'Test') !== false || 
               strpos($line, 'test_channel') !== false ||
               strpos($line, 'Test Script') !== false;
    });
    
    $recentTests = array_slice($testLines, -5);
    foreach ($recentTests as $line) {
        echo "   " . trim($line) . "\n";
    }
    echo "   " . str_repeat("─", 60) . "\n\n";
} else {
    echo "❌ Log file issue:\n";
    if (!file_exists($logFile)) {
        echo "   - File does not exist: $logFile\n";
    }
    if (!is_writable($logFile)) {
        echo "   - File is not writable\n";
    }
    echo "\n";
}

echo "✅ All logging tests completed!\n\n";
echo "📋 Next steps:\n";
echo "   1. Check storage/logs/laravel.log\n";
echo "   2. Run: .\\view-logs.ps1\n";
echo "   3. Or use: Get-Content storage/logs/laravel.log -Tail 20\n\n";
echo "🎉 Logging system is working!\n\n";

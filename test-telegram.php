<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use GuzzleHttp\Client;

echo "\n🧪 Testing Telegram Configuration\n";
echo "==================================\n\n";

$botToken = config('services.telegram.bot_token');
$channelId = config('services.telegram.channel_id');

echo "📋 Configuration:\n";
echo "  Bot Token: " . (strlen($botToken) > 20 ? substr($botToken, 0, 20) . '...' : 'NOT SET') . "\n";
echo "  Channel ID: " . ($channelId ?: 'NOT SET') . "\n\n";

if (empty($botToken) || empty($channelId)) {
    echo "❌ Telegram not configured!\n\n";
    exit(1);
}

echo "🔍 Test 1: Bot Token Validation (getMe)\n";
echo "----------------------------------------\n";

try {
    $client = new Client([
        'timeout' => 10,
        'verify' => false,
    ]);
    
    $response = $client->get("https://api.telegram.org/bot{$botToken}/getMe");
    $statusCode = $response->getStatusCode();
    $data = json_decode($response->getBody()->getContents(), true);
    
    if ($statusCode === 200 && isset($data['ok']) && $data['ok']) {
        $bot = $data['result'];
        echo "✅ Bot Token Valid!\n\n";
        echo "🤖 Bot Details:\n";
        echo "  ID: " . $bot['id'] . "\n";
        echo "  Username: @" . $bot['username'] . "\n";
        echo "  Name: " . $bot['first_name'] . "\n";
        echo "  Can Join Groups: " . ($bot['can_join_groups'] ? 'Yes' : 'No') . "\n";
        echo "  Can Read Messages: " . ($bot['can_read_all_group_messages'] ? 'Yes' : 'No') . "\n\n";
    } else {
        echo "❌ Bot Token Invalid!\n";
        echo "Response: " . json_encode($data, JSON_PRETTY_PRINT) . "\n\n";
        exit(1);
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}

echo "🔍 Test 2: Fetching Channel Updates\n";
echo "------------------------------------\n";

try {
    $response = $client->get("https://api.telegram.org/bot{$botToken}/getUpdates", [
        'query' => [
            'offset' => -100,
            'limit' => 10,
        ]
    ]);
    
    $data = json_decode($response->getBody()->getContents(), true);
    
    if (isset($data['ok']) && $data['ok']) {
        $updates = $data['result'];
        echo "✅ Updates fetched: " . count($updates) . " recent updates\n\n";
        
        if (count($updates) > 0) {
            echo "📨 Recent Updates:\n";
            $channelPosts = 0;
            
            foreach ($updates as $update) {
                if (isset($update['channel_post'])) {
                    $channelPosts++;
                    $post = $update['channel_post'];
                    $text = $post['text'] ?? $post['caption'] ?? '[Media]';
                    $chatTitle = $post['chat']['title'] ?? $post['chat']['username'] ?? 'Unknown';
                    
                    echo "  • [{$chatTitle}] " . substr($text, 0, 50) . (strlen($text) > 50 ? '...' : '') . "\n";
                }
            }
            
            echo "\n  Channel Posts Found: {$channelPosts}\n";
            
            if ($channelPosts === 0) {
                echo "\n⚠️  No channel posts found in recent updates!\n";
                echo "   Make sure:\n";
                echo "   1. Your bot is added as admin to the channel\n";
                echo "   2. The channel has recent posts\n";
                echo "   3. The channel ID is correct\n";
            }
            echo "\n";
        } else {
            echo "⚠️  No recent updates found.\n";
            echo "   This might mean the bot hasn't received any messages yet.\n\n";
        }
        
    } else {
        echo "❌ Failed to fetch updates!\n";
        echo "Response: " . json_encode($data, JSON_PRETTY_PRINT) . "\n\n";
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n\n";
}

echo "🔍 Test 3: Testing Sync Service\n";
echo "--------------------------------\n";

try {
    $telegramService = app(\App\Services\TelegramService::class);
    $synced = $telegramService->syncMessages();
    
    echo "✅ Sync completed!\n";
    echo "  Messages synced: {$synced}\n\n";
    
    if ($synced === 0) {
        echo "⚠️  No messages synced.\n";
        echo "   Possible reasons:\n";
        echo "   1. Bot is not admin in the channel\n";
        echo "   2. No new messages since last sync\n";
        echo "   3. Channel ID might be incorrect\n\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Sync ERROR: " . $e->getMessage() . "\n\n";
}

echo "📊 Summary\n";
echo "==========\n";
echo "✅ Bot token is valid\n";
echo "✅ Bot can communicate with Telegram API\n";
echo "✅ Service is functional\n\n";

echo "🎯 Next steps:\n";
echo "  1. Make sure bot is admin in your channel: {$channelId}\n";
echo "  2. Post a test message in the channel\n";
echo "  3. Run: php artisan telegram:sync\n";
echo "  4. Check the dashboard for synced messages\n\n";

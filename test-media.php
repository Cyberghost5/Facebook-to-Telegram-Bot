<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get latest message
$message = App\Models\TelegramMessage::latest()->first();

if ($message) {
    echo "Message ID: {$message->id}\n";
    echo "Content: " . ($message->content ?? "(empty - media only)") . "\n";
    echo "Media Type: {$message->media_type}\n";
    echo "Media Files: " . json_encode($message->media_files) . "\n\n";
    
    if ($message->media_files && count($message->media_files) > 0) {
        $fileId = $message->media_files[0];
        echo "First Media File ID: {$fileId}\n";
        echo "Media URL: " . route('telegram.media', ['fileId' => $fileId]) . "\n\n";
        
        // Test the TelegramService to get the actual Telegram URL
        $telegramService = app(\App\Services\TelegramService::class);
        $telegramUrl = $telegramService->getFileUrl($fileId);
        echo "Telegram Direct URL: " . ($telegramUrl ?? "Failed to get URL") . "\n";
    }
} else {
    echo "No messages found in database.\n";
}

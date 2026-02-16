<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check all messages for media files
$messages = App\Models\TelegramMessage::all();

echo "Total messages: " . $messages->count() . "\n\n";

foreach ($messages as $message) {
    if ($message->media_files) {
        $count = count($message->media_files);
        echo "Message {$message->id}: {$count} media file(s)\n";
        if ($count > 1) {
            echo "  ** MULTIPLE FILES **\n";
        }
    }
}

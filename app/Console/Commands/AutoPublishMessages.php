<?php

namespace App\Console\Commands;

use App\Models\TelegramMessage;
use App\Models\Setting;
use App\Services\FacebookService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AutoPublishMessages extends Command
{
    protected $signature = 'publish:auto';
    protected $description = 'Automatically publish approved messages to Facebook';

    public function handle(FacebookService $facebookService): int
    {
        Log::info('🤖 Console: Auto-Publish Started');
        
        $autoPublishEnabled = Setting::get('auto_publish_enabled', false);

        if (!$autoPublishEnabled) {
            Log::info('⚠️ Console: Auto-Publish Disabled');
            $this->warn('Auto-publish is disabled');
            return Command::SUCCESS;
        }

        $this->info('Checking for messages to auto-publish...');

        $messages = TelegramMessage::where('status', 'approved')
            ->where('auto_publish', true)
            ->orderBy('telegram_date', 'asc')
            ->limit(10) // Publish max 10 at a time
            ->get();

        if ($messages->isEmpty()) {
            Log::info('📄 Console: No Messages to Publish');
            $this->info('No messages to publish');
            return Command::SUCCESS;
        }

        Log::info('📤 Console: Publishing Messages', ['count' => $messages->count()]);
        
        $successCount = 0;
        $failCount = 0;

        foreach ($messages as $message) {
            $this->info("Publishing message {$message->id}...");

            $result = $facebookService->publishMessage($message);

            if ($result['success']) {
                $successCount++;
                $this->info("✓ Published successfully");
            } else {
                $failCount++;
                $this->error("✗ Failed: {$result['error']}");
            }
        }

        Log::info('📊 Console: Auto-Publish Completed', [
            'success' => $successCount,
            'failed' => $failCount,
            'total' => $messages->count()
        ]);
        
        $this->info("Published {$successCount} messages, {$failCount} failed");

        return Command::SUCCESS;
    }
}

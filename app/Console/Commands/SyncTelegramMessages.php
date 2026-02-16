<?php

namespace App\Console\Commands;

use App\Models\TelegramMessage;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncTelegramMessages extends Command
{
    protected $signature = 'telegram:sync';
    protected $description = 'Sync messages from Telegram channel';

    public function handle(TelegramService $telegramService): int
    {
        Log::info('🔄 Console: Telegram Sync Started');
        $this->info('Syncing messages from Telegram...');

        $synced = $telegramService->syncMessages();

        Log::info('✅ Console: Telegram Sync Completed', ['synced' => $synced]);
        $this->info("Synced {$synced} messages successfully!");

        return Command::SUCCESS;
    }
}

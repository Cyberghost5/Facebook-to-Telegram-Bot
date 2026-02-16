<?php

namespace App\Services;

use App\Models\TelegramMessage;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TelegramService
{
    private Client $client;
    private string $botToken;
    private string $channelId;
    private string $apiUrl;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token') ?? '';
        $this->channelId = config('services.telegram.channel_id') ?? '';
        $this->apiUrl = "https://api.telegram.org/bot{$this->botToken}/";
        
        $this->client = new Client([
            'base_uri' => $this->apiUrl,
            'timeout' => 30,
            'http_errors' => false,
            'verify' => false, // Disable SSL verification for local development
        ]);
    }

    /**
     * Fetch latest messages from Telegram channel
     */
    public function fetchChannelMessages(int $limit = 50): array
    {
        Log::debug('📡 Fetching Telegram Updates', ['limit' => $limit]);
        
        try {
            $response = $this->client->get('getUpdates', [
                'query' => [
                    'offset' => -1,
                    'limit' => $limit,
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!$data['ok']) {
                Log::error('❌ Telegram API Error', ['error' => $data['description'] ?? 'Unknown error']);
                throw new \Exception('Telegram API error: ' . ($data['description'] ?? 'Unknown error'));
            }

            Log::debug('📬 Telegram Updates Received', ['count' => count($data['result'] ?? [])]);
            Log::debug('📋 Raw Telegram Response', ['data' => $data]);
            
            return $data['result'] ?? [];
        } catch (\Exception $e) {
            Log::error('Failed to fetch Telegram messages: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Sync messages from Telegram to database
     */
    public function syncMessages(): int
    {
        Log::info('🔄 Telegram Sync Started', [
            'channel_id' => $this->channelId,
            'timestamp' => now()->toDateTimeString()
        ]);
        
        $updates = $this->fetchChannelMessages();
        $synced = 0;

        foreach ($updates as $update) {
            if (!isset($update['channel_post'])) {
                continue;
            }

            $message = $update['channel_post'];
            
            Log::debug('📨 Processing Channel Post', ['message' => $message]);
            
            if ($this->saveMessage($message)) {
                $synced++;
            }
        }

        Log::info('✅ Telegram Sync Completed', [
            'messages_synced' => $synced,
            'total_updates' => count($updates)
        ]);

        return $synced;
    }

    /**
     * Save or update a Telegram message in database
     */
    private function saveMessage(array $message): bool
    {
        try {
            $messageId = $message['message_id'];
            $channelId = $message['chat']['id'] ?? $this->channelId;
            
            $content = $message['text'] ?? $message['caption'] ?? null;
            $mediaType = $this->detectMediaType($message);
            $mediaFiles = $this->extractMediaFiles($message);
            $mediaGroupId = $message['media_group_id'] ?? null;
            
            Log::debug('💾 Saving Telegram Message', [
                'message_id' => $messageId,
                'has_content' => !empty($content),
                'media_type' => $mediaType,
                'media_count' => $mediaFiles ? count($mediaFiles) : 0,
                'media_group_id' => $mediaGroupId
            ]);

            TelegramMessage::updateOrCreate(
                ['telegram_message_id' => $messageId],
                [
                    'channel_id' => $channelId,
                    'content' => $content,
                    'media_type' => $mediaType,
                    'media_files' => $mediaFiles,
                    'media_group_id' => $mediaGroupId,
                    'views' => $message['views'] ?? 0,
                    'telegram_date' => date('Y-m-d H:i:s', $message['date']),
                ]
            );

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to save message: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Detect media type from message
     */
    private function detectMediaType(array $message): ?string
    {
        if (isset($message['photo'])) return 'photo';
        if (isset($message['video'])) return 'video';
        if (isset($message['document'])) return 'document';
        if (isset($message['animation'])) return 'animation';
        if (isset($message['audio'])) return 'audio';
        if (isset($message['voice'])) return 'voice';
        
        return null;
    }

    /**
     * Extract media file IDs from message
     */
    private function extractMediaFiles(array $message): ?array
    {
        $files = [];

        if (isset($message['photo'])) {
            // Get the largest photo size
            $photo = end($message['photo']);
            $files[] = $photo['file_id'];
        }

        if (isset($message['video'])) {
            $files[] = $message['video']['file_id'];
        }

        if (isset($message['document'])) {
            $files[] = $message['document']['file_id'];
        }

        if (isset($message['animation'])) {
            $files[] = $message['animation']['file_id'];
        }

        return empty($files) ? null : $files;
    }

    /**
     * Download media file from Telegram
     */
    public function downloadMedia(string $fileId): ?string
    {
        try {
            // Get file path from Telegram
            $response = $this->client->get('getFile', [
                'query' => ['file_id' => $fileId]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!$data['ok']) {
                throw new \Exception('Failed to get file info');
            }

            $filePath = $data['result']['file_path'];
            $fileUrl = "https://api.telegram.org/file/bot{$this->botToken}/{$filePath}";

            // Download file
            $fileContent = file_get_contents($fileUrl);
            
            if ($fileContent === false) {
                throw new \Exception('Failed to download file');
            }

            // Save to storage
            $fileName = 'telegram/' . basename($filePath);
            Storage::disk('public')->put($fileName, $fileContent);

            return Storage::disk('public')->path($fileName);
        } catch (\Exception $e) {
            Log::error('Failed to download media: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get file URL for display
     */
    public function getFileUrl(string $fileId): ?string
    {
        try {
            $response = $this->client->get('getFile', [
                'query' => ['file_id' => $fileId]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!$data['ok']) {
                return null;
            }

            $filePath = $data['result']['file_path'];
            return "https://api.telegram.org/file/bot{$this->botToken}/{$filePath}";
        } catch (\Exception $e) {
            Log::error('Failed to get file URL: ' . $e->getMessage());
            return null;
        }
    }
}

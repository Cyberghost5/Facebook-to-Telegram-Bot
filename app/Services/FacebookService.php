<?php

namespace App\Services;

use App\Models\TelegramMessage;
use App\Models\PublishLog;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class FacebookService
{
    private Client $client;
    private string $pageId;
    private string $pageAccessToken;
    private ?string $instagramAccountId;
    private string $graphApiVersion = 'v18.0';

    public function __construct()
    {
        $this->pageId = config('services.facebook.page_id') ?? '';
        $this->pageAccessToken = config('services.facebook.page_access_token') ?? '';
        $this->instagramAccountId = config('services.facebook.instagram_account_id');
        
        $this->client = new Client([
            'base_uri' => "https://graph.facebook.com/{$this->graphApiVersion}/",
            'timeout' => 60,
            'http_errors' => false,
            'verify' => false, // Disable SSL verification for local development
        ]);
    }

    /**
     * Publish a Telegram message to Facebook
     */
    public function publishMessage(TelegramMessage $message): array
    {
        Log::info('📤 Publishing to Facebook', [
            'message_id' => $message->id,
            'telegram_msg_id' => $message->telegram_message_id,
            'media_type' => $message->media_type,
            'has_content' => !empty($message->content)
        ]);
        
        $log = PublishLog::create([
            'telegram_message_id' => $message->id,
            'status' => 'pending',
            'attempted_at' => now(),
        ]);

        try {
            $result = match($message->media_type) {
                'photo' => $this->publishPhoto($message),
                'video' => $this->publishVideo($message),
                default => $this->publishTextPost($message),
            };

            if ($result['success']) {
                $message->update([
                    'status' => 'published',
                    'published_at' => now(),
                    'facebook_post_id' => $result['post_id'],
                ]);

                $log->update([
                    'status' => 'success',
                    'facebook_post_id' => $result['post_id'],
                    'response_data' => $result,
                ]);

                Log::info('✅ Facebook Publish Successful', [
                    'message_id' => $message->id,
                    'facebook_post_id' => $result['post_id']
                ]);

                // Publish to Instagram if enabled
                if ($message->post_to_instagram && $this->instagramAccountId) {
                    Log::info('📸 Publishing to Instagram', ['message_id' => $message->id]);
                    $igResult = $this->publishToInstagram($message);
                    
                    if ($igResult['success']) {
                        $message->update(['instagram_post_id' => $igResult['post_id']]);
                        Log::info('✅ Instagram Publish Successful', [
                            'message_id' => $message->id,
                            'instagram_post_id' => $igResult['post_id']
                        ]);
                    } else {
                        Log::warning('⚠️ Instagram Publish Failed', [
                            'message_id' => $message->id,
                            'error' => $igResult['error']
                        ]);
                    }
                }

                return ['success' => true, 'post_id' => $result['post_id']];
            }

            throw new \Exception($result['error'] ?? 'Unknown error');

        } catch (\Exception $e) {
            Log::error('❌ Facebook Publish Failed', [
                'message_id' => $message->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Publish text-only post
     */
    private function publishTextPost(TelegramMessage $message): array
    {
        Log::debug('📝 Publishing Text Post');
        
        try {
            $response = $this->client->post("{$this->pageId}/feed", [
                'form_params' => [
                    'message' => $message->content ?? '',
                    'access_token' => $this->pageAccessToken,
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return [
                'success' => true,
                'post_id' => $data['id'] ?? null,
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Publish photo post
     */
    private function publishPhoto(TelegramMessage $message): array
    {
        Log::debug('📷 Publishing Photo Post', ['media_files' => $message->media_files]);
        
        try {
            $telegramService = new TelegramService();
            
            if (!$message->media_files || empty($message->media_files)) {
                throw new \Exception('No media files found');
            }

            $fileId = $message->media_files[0];
            $filePath = $telegramService->downloadMedia($fileId);

            if (!$filePath) {
                throw new \Exception('Failed to download photo from Telegram');
            }

            $response = $this->client->post("{$this->pageId}/photos", [
                'multipart' => [
                    [
                        'name' => 'source',
                        'contents' => fopen($filePath, 'r'),
                    ],
                    [
                        'name' => 'message',
                        'contents' => $message->content ?? '',
                    ],
                    [
                        'name' => 'access_token',
                        'contents' => $this->pageAccessToken,
                    ],
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            // Clean up downloaded file
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            return [
                'success' => true,
                'post_id' => $data['post_id'] ?? $data['id'] ?? null,
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Publish video post
     */
    private function publishVideo(TelegramMessage $message): array
    {
        try {
            $telegramService = new TelegramService();
            
            if (!$message->media_files || empty($message->media_files)) {
                throw new \Exception('No media files found');
            }

            $fileId = $message->media_files[0];
            $filePath = $telegramService->downloadMedia($fileId);

            if (!$filePath) {
                throw new \Exception('Failed to download video from Telegram');
            }

            // For large videos, use resumable upload
            $response = $this->client->post("{$this->pageId}/videos", [
                'multipart' => [
                    [
                        'name' => 'source',
                        'contents' => fopen($filePath, 'r'),
                    ],
                    [
                        'name' => 'description',
                        'contents' => $message->content ?? '',
                    ],
                    [
                        'name' => 'access_token',
                        'contents' => $this->pageAccessToken,
                    ],
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            // Clean up downloaded file
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            return [
                'success' => true,
                'post_id' => $data['id'] ?? null,
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get post insights
     */
    public function getPostInsights(string $postId): ?array
    {
        try {
            $response = $this->client->get("{$postId}", [
                'query' => [
                    'fields' => 'likes.summary(true),comments.summary(true),shares',
                    'access_token' => $this->pageAccessToken,
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('Failed to get post insights: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Delete a post from Facebook
     */
    public function deletePost(string $postId): bool
    {
        try {
            $this->client->delete("{$postId}", [
                'query' => [
                    'access_token' => $this->pageAccessToken,
                ]
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete post: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Publish to Instagram
     */
    private function publishToInstagram(TelegramMessage $message): array
    {
        if (!$this->instagramAccountId) {
            return [
                'success' => false,
                'error' => 'Instagram account ID not configured'
            ];
        }

        try {
            $telegramService = new TelegramService();
            
            // Instagram only supports photo and video posts with media
            if (!$message->media_files || empty($message->media_files)) {
                return [
                    'success' => false,
                    'error' => 'Instagram requires media (photo or video)'
                ];
            }

            $fileId = $message->media_files[0];
            $telegramFileUrl = $telegramService->getFileUrl($fileId);

            if (!$telegramFileUrl) {
                throw new \Exception('Failed to get media URL from Telegram');
            }

            // Step 1: Create media container
            $containerParams = [
                'image_url' => $telegramFileUrl,
                'caption' => $message->content ?? '',
                'access_token' => $this->pageAccessToken,
            ];

            if ($message->media_type === 'video') {
                $containerParams = [
                    'video_url' => $telegramFileUrl,
                    'caption' => $message->content ?? '',
                    'media_type' => 'VIDEO',
                    'access_token' => $this->pageAccessToken,
                ];
            }

            $response = $this->client->post("{$this->instagramAccountId}/media", [
                'form_params' => $containerParams
            ]);

            $containerData = json_decode($response->getBody()->getContents(), true);

            if (!isset($containerData['id'])) {
                throw new \Exception('Failed to create Instagram media container');
            }

            $containerId = $containerData['id'];

            // Step 2: Publish the container
            $publishResponse = $this->client->post("{$this->instagramAccountId}/media_publish", [
                'form_params' => [
                    'creation_id' => $containerId,
                    'access_token' => $this->pageAccessToken,
                ]
            ]);

            $publishData = json_decode($publishResponse->getBody()->getContents(), true);

            return [
                'success' => true,
                'post_id' => $publishData['id'] ?? null,
            ];

        } catch (\Exception $e) {
            Log::error('❌ Instagram Publish Failed', [
                'message_id' => $message->id,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}

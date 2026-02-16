<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    /**
     * Show settings page
     */
    public function index()
    {
        $settings = [
            'auto_publish_enabled' => Setting::get('auto_publish_enabled', false),
            'auto_publish_interval' => Setting::get('auto_publish_interval', 30),
            'telegram_bot_token' => config('services.telegram.bot_token'),
            'telegram_channel_id' => config('services.telegram.channel_id'),
            'facebook_page_id' => config('services.facebook.page_id'),
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        Log::info('⚙️ Settings Update Initiated', [
            'ip' => request()->ip(),
            'has_interval' => $request->filled('auto_publish_interval'),
            'has_auto_publish' => $request->has('auto_publish_enabled'),
            'has_api_credentials' => $request->filled('telegram_bot_token')
        ]);
        
        $request->validate([
            'auto_publish_interval' => 'nullable|integer|min:5|max:1440',
            'telegram_bot_token' => 'nullable|string',
            'telegram_channel_id' => 'nullable|string',
            'facebook_page_id' => 'nullable|string',
            'facebook_page_access_token' => 'nullable|string',
        ]);

        // Update API credentials in .env if provided
        if ($request->filled('telegram_bot_token') || $request->filled('telegram_channel_id') || 
            $request->filled('facebook_page_id') || $request->filled('facebook_page_access_token')) {
            
            $this->updateEnvFile([
                'TELEGRAM_BOT_TOKEN' => $request->input('telegram_bot_token'),
                'TELEGRAM_CHANNEL_ID' => $request->input('telegram_channel_id'),
                'FACEBOOK_PAGE_ID' => $request->input('facebook_page_id'),
                'FACEBOOK_PAGE_ACCESS_TOKEN' => $request->input('facebook_page_access_token'),
            ]);
            
            Log::info('🔑 API Credentials Updated', [
                'updated_telegram' => $request->filled('telegram_bot_token'),
                'updated_facebook' => $request->filled('facebook_page_id')
            ]);
        }

        // Handle checkbox - if not present in request, it means unchecked
        $autoPublishEnabled = $request->has('auto_publish_enabled') ? '1' : '0';
        Setting::set('auto_publish_enabled', $autoPublishEnabled, 'boolean');

        if ($request->filled('auto_publish_interval')) {
            Setting::set('auto_publish_interval', $request->auto_publish_interval, 'integer');
        }

        Log::info('✅ Settings Updated', [
            'auto_publish_enabled' => $autoPublishEnabled,
            'auto_publish_interval' => $request->auto_publish_interval
        ]);

        return redirect()->back()->with('success', 'Settings updated successfully! Refresh the page to see changes.');
    }

    /**
     * Test Telegram connection
     */
    public function testTelegram()
    {
        Log::info('🧪 Testing Telegram Connection', ['ip' => request()->ip()]);
        
        try {
            $botToken = config('services.telegram.bot_token');
            
            if (empty($botToken) || $botToken === 'your_telegram_bot_token_here') {
                return response()->json([
                    'success' => false,
                    'message' => 'Telegram bot token not configured. Please update your .env file.',
                ], 400);
            }

            $telegramService = app(\App\Services\TelegramService::class);
            
            // Test with getMe endpoint to verify bot token
            $client = new \GuzzleHttp\Client([
                'base_uri' => "https://api.telegram.org/bot{$botToken}/",
                'timeout' => 10,
                'verify' => false,
            ]);
            
            $response = $client->get('getMe');
            $data = json_decode($response->getBody()->getContents(), true);
            
            if (!$data['ok']) {
                throw new \Exception($data['description'] ?? 'Invalid bot token');
            }
            
            $botInfo = $data['result'];
            
            Log::info('✅ Telegram Test Successful', [
                'bot_username' => $botInfo['username'],
                'bot_id' => $botInfo['id']
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Telegram connection successful! Bot: @' . $botInfo['username'],
                'data' => $botInfo,
            ]);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            Log::warning('❌ Telegram Test Failed', [
                'error' => 'Invalid bot token or unauthorized',
                'code' => $e->getCode()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Telegram connection failed: Invalid bot token or unauthorized',
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Telegram connection failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test Facebook connection
     */
    public function testFacebook()
    {
        try {
            $pageId = config('services.facebook.page_id');
            $pageAccessToken = config('services.facebook.page_access_token');
            
            if (empty($pageAccessToken) || $pageAccessToken === 'your_page_access_token') {
                return response()->json([
                    'success' => false,
                    'message' => 'Facebook page access token not configured. Please update your .env file.',
                ], 400);
            }
            
            if (empty($pageId) || $pageId === 'your_facebook_page_id') {
                return response()->json([
                    'success' => false,
                    'message' => 'Facebook page ID not configured. Please update your .env file.',
                ], 400);
            }

            // Test the token by fetching page info
            $client = new \GuzzleHttp\Client([
                'base_uri' => 'https://graph.facebook.com/v18.0/',
                'timeout' => 10,
                'verify' => false,
            ]);
            
            $response = $client->get("{$pageId}", [
                'query' => [
                    'fields' => 'id,name,access_token',
                    'access_token' => $pageAccessToken,
                ]
            ]);
            
            $data = json_decode($response->getBody()->getContents(), true);
            
            return response()->json([
                'success' => true,
                'message' => 'Facebook connection successful! Page: ' . $data['name'],
                'data' => [
                    'page_name' => $data['name'],
                    'page_id' => $data['id'],
                ],
            ]);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $response = json_decode($e->getResponse()->getBody()->getContents(), true);
            $errorMessage = $response['error']['message'] ?? 'Invalid token or page ID';
            
            return response()->json([
                'success' => false,
                'message' => 'Facebook connection failed: ' . $errorMessage,
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Facebook connection error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update .env file with new values
     */
    private function updateEnvFile(array $data)
    {
        $envFile = base_path('.env');
        $envContent = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            if ($value === null) {
                continue;
            }

            // Escape special characters
            $value = str_replace('"', '\\"', $value);
            
            // Check if key exists
            $pattern = "/^{$key}=.*/m";
            if (preg_match($pattern, $envContent)) {
                // Update existing key
                $envContent = preg_replace(
                    $pattern,
                    "{$key}={$value}",
                    $envContent
                );
            } else {
                // Add new key
                $envContent .= "\n{$key}={$value}";
            }
        }

        file_put_contents($envFile, $envContent);
        
        // Clear config cache
        \Artisan::call('config:clear');
    }
}
